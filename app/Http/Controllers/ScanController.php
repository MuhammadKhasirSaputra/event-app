<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        // Riwayat scan hari ini (status 'Hadir')
        $todayScans = Booking::with('event')
            ->where('status', 'Hadir')
            ->whereDate('attended_at', today())
            ->latest('attended_at')
            ->get();

        return view('scan.index', compact('todayScans'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|string',
        ], [
            'ticket_code.required' => 'Kode tiket wajib diisi.',
        ]);

        $code    = strtoupper(trim($request->ticket_code));
        $booking = Booking::with('event')
            ->where('ticket_code', $code)
            ->first();

        // Kode tidak ditemukan
        if (! $booking) {
            return redirect()->route('scan.index')
                ->with('scan_error', "Kode tiket \"$code\" tidak ditemukan dalam sistem.")
                ->withInput();
        }

        // Sudah hadir
        if ($booking->status === 'Hadir') {
            return redirect()->route('scan.index')
                ->with('scan_error', "Tiket {$code} sudah digunakan sebelumnya pada {$booking->attended_at?->format('d M Y H:i')}.")
                ->withInput();
        }

        // Ditolak
        if ($booking->status === 'Ditolak') {
            return redirect()->route('scan.index')
                ->with('scan_error', "Tiket {$code} ditolak dan tidak dapat digunakan.")
                ->withInput();
        }

        // Menunggu (belum disetujui)
        if ($booking->status === 'Menunggu') {
            return redirect()->route('scan.index')
                ->with('scan_error', "Tiket {$code} belum disetujui oleh admin. Status: Menunggu.")
                ->withInput();
        }

        // Valid & Disetujui — tandai hadir
        $booking->update([
            'status'      => 'Hadir',
            'attended_at' => now(),
        ]);

        $bookingResult = [
            'ticket_code'      => $booking->ticket_code,
            'participant_name' => $booking->participant_name,
            'ticket_type'      => $booking->ticket_type,
            'event_name'       => $booking->event->name ?? '-',
        ];

        return redirect()->route('scan.index')
            ->with('scan_success', "Selamat datang, {$booking->participant_name}! Kehadiran tercatat.")
            ->with('booking_result', $bookingResult);
    }
}