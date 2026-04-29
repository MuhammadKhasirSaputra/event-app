<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // ── Halaman pilih metode pembayaran ───────────────────────────────────────
    public function show(Booking $booking)
    {
        $payment = $booking->payment;

        if ($payment && $payment->status === 'Dibayar') {
            return redirect()->route('bookings.show', $booking)
                ->with('info', 'Pembayaran sudah selesai.');
        }

        $booking->load('event');
        return view('payments.show', compact('booking', 'payment'));
    }

    // ── Proses pilihan metode ─────────────────────────────────────────────────
    public function choose(Request $request, Booking $booking)
    {
        $request->validate([
            'method' => 'required|in:midtrans,manual',
        ]);

        $existingPayment = $booking->payment;

        // Kalau sudah lunas, tolak
        if ($existingPayment && $existingPayment->status === 'Dibayar') {
            return redirect()->route('bookings.show', $booking)
                ->with('info', 'Pembayaran sudah selesai.');
        }

        // Kalau ada payment aktif (Menunggu) dengan metode SAMA, lanjutkan saja — jangan buat baru
        if ($existingPayment && $existingPayment->status === 'Menunggu' && $existingPayment->method === $request->method) {
            if ($request->method === 'midtrans') {
                return view('payments.midtrans', compact('booking'))->with('payment', $existingPayment);
            }
            $booking->load('event');
            $bankAccounts = $this->getBankAccounts();
            $payment = $existingPayment;
            return view('payments.manual', compact('booking', 'payment', 'bankAccounts'));
        }

        // Kalau ganti metode — hapus payment lama yang masih Menunggu, buat baru
        if ($existingPayment && $existingPayment->status === 'Menunggu' && $existingPayment->method !== $request->method) {
            // Hapus bukti upload lama kalau ada
            if ($existingPayment->manual_proof) {
                Storage::disk('public')->delete($existingPayment->manual_proof);
            }
            $existingPayment->delete();
        }

        if ($request->method === 'midtrans') {
            return $this->initMidtrans($booking);
        }

        return $this->showManualForm($booking);
    }

    // ── MIDTRANS: buat Snap Token ─────────────────────────────────────────────
    private function initMidtrans(Booking $booking)
    {
        // Buat payment baru (payment lama sudah dihapus di choose())
        $payment = Payment::create([
            'booking_id'        => $booking->id,
            'method'            => 'midtrans',
            'payment_code'      => Payment::generatePaymentCode(),
            'status'            => 'Menunggu',
            'amount'            => $booking->price,
            'midtrans_order_id' => 'ORDER-' . $booking->ticket_code . '-' . time(),
            'expires_at'        => now()->addHours(24),
        ]);

        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => (int) $booking->price,
            ],
            'customer_details' => [
                'first_name' => $booking->participant_name,
                'email'      => $booking->participant_email,
                'phone'      => $booking->participant_phone,
            ],
            'item_details' => [
                [
                    'id'       => $booking->event->id,
                    'price'    => (int) $booking->price,
                    'quantity' => 1,
                    'name'     => $booking->event->name . ' (' . $booking->ticket_type . ')',
                ],
            ],
            'expiry' => [
                'duration' => 24,
                'unit'     => 'hours',
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $payment->update(['midtrans_snap_token' => $snapToken]);
        } catch (\Exception $e) {
            $payment->delete(); // rollback kalau gagal
            return back()->with('error', 'Gagal menghubungi Midtrans: ' . $e->getMessage());
        }

        return view('payments.midtrans', compact('booking', 'payment'));
    }

    // ── MIDTRANS: webhook notifikasi ──────────────────────────────────────────
    public function midtransCallback(Request $request)
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        $notification = new \Midtrans\Notification();

        $orderId           = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus       = $notification->fraud_status;
        $paymentType       = $notification->payment_type;
        $transactionId     = $notification->transaction_id;

        $payment = Payment::where('midtrans_order_id', $orderId)->first();
        if (!$payment) return response('Not Found', 404);

        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            $this->markPaid($payment, $paymentType, $transactionId);
        } elseif ($transactionStatus === 'settlement') {
            $this->markPaid($payment, $paymentType, $transactionId);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->update(['status' => 'Gagal']);
            $payment->booking->update(['payment_status' => 'Gagal']);
        }

        return response('OK', 200);
    }

    private function markPaid(Payment $payment, string $type, string $transactionId): void
    {
        $payment->update([
            'status'                  => 'Dibayar',
            'midtrans_payment_type'   => $type,
            'midtrans_transaction_id' => $transactionId,
            'midtrans_paid_at'        => now(),
        ]);

        $payment->booking->update([
            'status'         => 'Disetujui',
            'payment_status' => 'Lunas',
        ]);
    }

    // ── MIDTRANS: halaman sukses/gagal ────────────────────────────────────────
    public function midtransFinish(Request $request, Booking $booking)
    {
        $booking->load('event', 'payment');
        return view('payments.finish', compact('booking'));
    }

    // ── MANUAL: form upload bukti ─────────────────────────────────────────────
    private function showManualForm(Booking $booking)
    {
        $payment = Payment::create([
            'booking_id'   => $booking->id,
            'method'       => 'manual',
            'payment_code' => Payment::generatePaymentCode(),
            'status'       => 'Menunggu',
            'amount'       => $booking->price,
            'expires_at'   => now()->addHours(48),
        ]);

        $booking->load('event');
        $bankAccounts = $this->getBankAccounts();

        return view('payments.manual', compact('booking', 'payment', 'bankAccounts'));
    }

    private function getBankAccounts(): array
    {
        return config('payment.bank_accounts', [
            ['bank' => 'BCA',     'number' => '1234567890', 'name' => 'EventHub Official'],
            ['bank' => 'Mandiri', 'number' => '0987654321', 'name' => 'EventHub Official'],
            ['bank' => 'BRI',     'number' => '1122334455', 'name' => 'EventHub Official'],
        ]);
    }

    // ── MANUAL: simpan bukti transfer ─────────────────────────────────────────
    public function uploadProof(Request $request, Booking $booking)
    {
        $request->validate([
            'proof'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'bank_name'    => 'required|string',
            'account_name' => 'required|string',
        ]);

        $payment = $booking->payment;
        if (!$payment || $payment->method !== 'manual') {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $path = $request->file('proof')->store('payment-proofs', 'public');

        $payment->update([
            'manual_proof'        => $path,
            'manual_bank_name'    => $request->bank_name,
            'manual_account_name' => $request->account_name,
            'status'              => 'Menunggu',
        ]);

        $booking->update(['payment_status' => 'Menunggu Konfirmasi']);

        return redirect()->route('payments.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }

    // ── ADMIN: konfirmasi manual ──────────────────────────────────────────────
    public function confirmManual(Booking $booking)
    {
        $payment = $booking->payment;
        if (!$payment) return back()->with('error', 'Data pembayaran tidak ditemukan.');

        $payment->update([
            'status'              => 'Dibayar',
            'manual_confirmed_at' => now(),
            'manual_confirmed_by' => auth()->id(),
        ]);

        $booking->update([
            'status'         => 'Disetujui',
            'payment_status' => 'Lunas',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    // ── ADMIN: tolak manual ───────────────────────────────────────────────────
    public function rejectManual(Booking $booking)
    {
        $payment = $booking->payment;
        if (!$payment) return back()->with('error', 'Data pembayaran tidak ditemukan.');

        $payment->update(['status' => 'Gagal']);
        $booking->update(['payment_status' => 'Gagal']);

        return back()->with('error', 'Pembayaran ditolak.');
    }

    // ── Daftar semua pembayaran (admin) ───────────────────────────────────────
    public function index(Request $request)
    {
        $query = Payment::with(['booking.event'])->latest();

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }
        if ($request->filled('method') && $request->method !== 'Semua') {
            $query->where('method', $request->method);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('payment_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('booking', fn($b) => $b
                      ->where('ticket_code', 'like', '%' . $request->search . '%')
                      ->orWhere('participant_name', 'like', '%' . $request->search . '%'));
            });
        }

        $payments        = $query->paginate(15)->withQueryString();
        $totalPayments   = Payment::count();
        $totalLunas      = Payment::where('status', 'Dibayar')->count();
        $totalMenunggu   = Payment::where('status', 'Menunggu')->count();
        $totalPendapatan = Payment::where('status', 'Dibayar')->sum('amount');

        return view('payments.index', compact(
            'payments', 'totalPayments', 'totalLunas', 'totalMenunggu', 'totalPendapatan'
        ));
    }
}