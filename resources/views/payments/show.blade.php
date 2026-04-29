@extends('layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 text-sm">Pilih metode pembayaran untuk tiket kamu</p>
    </div>

    @if(session('error'))
        <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-5 text-sm">
            <i class="fa-solid fa-circle-xmark"></i>{{ session('error') }}
        </div>
    @endif

    {{-- ── SUDAH LUNAS ─────────────────────────────────────── --}}
    @if($payment && $payment->status === 'Dibayar')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
        <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-circle-check text-green-500 text-4xl"></i>
        </div>
        <h3 class="text-xl font-bold text-green-600 mb-1">Pembayaran Lunas!</h3>
        <p class="text-gray-500 text-sm mb-6">Tiket kamu sudah aktif dan siap digunakan</p>
        <a href="{{ route('bookings.show', $booking) }}"
           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-2.5 rounded-xl transition">
            <i class="fa-solid fa-ticket"></i> Lihat Tiket
        </a>
    </div>

    {{-- ── MENUNGGU KONFIRMASI MANUAL ───────────────────────── --}}
    @elseif($payment && $payment->status === 'Menunggu' && $payment->method === 'manual' && $payment->manual_proof)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
        <div class="w-20 h-20 rounded-full bg-yellow-100 flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-clock text-yellow-500 text-4xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-1">Menunggu Konfirmasi Admin</h3>
        <p class="text-gray-500 text-sm mb-1">Bukti pembayaran kamu sudah diterima</p>
        <p class="text-gray-400 text-xs mb-5">Konfirmasi biasanya dalam 1×24 jam kerja</p>
        <div class="inline-block border border-gray-200 rounded-xl overflow-hidden">
            <img src="{{ asset('storage/' . $payment->manual_proof) }}" class="max-h-32 block" alt="Bukti Transfer">
        </div>
    </div>

    {{-- ── PILIH METODE PEMBAYARAN ──────────────────────────── --}}
    @else

    {{-- Ringkasan Pesanan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <div class="flex items-center justify-between mb-4">
            <span class="font-semibold text-gray-800 text-sm">Ringkasan Pesanan</span>
            <span class="font-mono text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-lg border border-gray-200">
                {{ $booking->ticket_code }}
            </span>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-regular fa-calendar text-blue-500 text-lg"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-gray-900 text-sm truncate">{{ $booking->event->name }}</div>
                <div class="text-gray-400 text-xs mt-0.5">
                    {{ \Carbon\Carbon::parse($booking->event->event_date)->translatedFormat('d F Y') }}
                    &bull; {{ $booking->event->location }}
                </div>
                <div class="text-gray-400 text-xs">{{ $booking->participant_name }} &bull; {{ $booking->ticket_type }}</div>
            </div>
            <div class="text-right flex-shrink-0">
                <div class="font-bold text-blue-600 text-lg">Rp {{ number_format($booking->price, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    {{-- Pilih Metode --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <h6 class="font-semibold text-gray-800 text-sm mb-4">Pilih Metode Pembayaran</h6>

        <form action="{{ route('payments.choose', $booking) }}" method="POST" id="paymentForm">
            @csrf

            {{-- Midtrans --}}
            <label for="method_midtrans"
                   class="payment-option flex items-center gap-4 border-2 border-gray-200 rounded-xl p-4 mb-3 cursor-pointer transition-all hover:border-blue-300"
                   id="label_midtrans">
                <input type="radio" name="method" value="midtrans" id="method_midtrans"
                       class="w-4 h-4 accent-blue-600 flex-shrink-0" checked
                       onchange="updateSelection()">
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-gray-900 text-sm">Bayar Online via Midtrans</div>
                    <div class="text-gray-400 text-xs mt-0.5">QRIS, GoPay, OVO, Dana, ShopeePay, Transfer Bank, Kartu Kredit</div>
                </div>
                <div class="flex gap-1.5 flex-wrap justify-end flex-shrink-0">
                    <span class="text-xs bg-gray-100 text-gray-600 border border-gray-200 px-2 py-0.5 rounded-md font-medium">QRIS</span>
                    <span class="text-xs bg-green-50 text-green-600 border border-green-200 px-2 py-0.5 rounded-md font-medium">GoPay</span>
                    <span class="text-xs bg-purple-50 text-purple-600 border border-purple-200 px-2 py-0.5 rounded-md font-medium">OVO</span>
                    <span class="text-xs bg-blue-50 text-blue-600 border border-blue-200 px-2 py-0.5 rounded-md font-medium">Dana</span>
                </div>
            </label>

            {{-- Manual --}}
            <label for="method_manual"
                   class="payment-option flex items-center gap-4 border-2 border-gray-200 rounded-xl p-4 mb-5 cursor-pointer transition-all hover:border-blue-300"
                   id="label_manual">
                <input type="radio" name="method" value="manual" id="method_manual"
                       class="w-4 h-4 accent-blue-600 flex-shrink-0"
                       onchange="updateSelection()">
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-gray-900 text-sm">Transfer Manual</div>
                    <div class="text-gray-400 text-xs mt-0.5">Transfer ke rekening bank, lalu upload bukti bayar</div>
                </div>
                <div class="flex gap-1.5 flex-wrap justify-end flex-shrink-0">
                    <span class="text-xs bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 rounded-md font-medium">BCA</span>
                    <span class="text-xs bg-yellow-50 text-yellow-700 border border-yellow-200 px-2 py-0.5 rounded-md font-medium">Mandiri</span>
                    <span class="text-xs bg-blue-50 text-blue-900 border border-blue-200 px-2 py-0.5 rounded-md font-medium">BRI</span>
                </div>
            </label>

            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-semibold py-3 rounded-xl transition-all text-sm shadow-sm">
                <i class="fa-solid fa-arrow-right"></i> Lanjutkan Pembayaran
            </button>
        </form>
    </div>

    {{-- Footer note --}}
    <p class="text-center text-gray-400 text-xs flex items-center justify-center gap-1.5">
        <i class="fa-solid fa-shield-halved text-gray-400"></i>
        Pembayaran aman & terenkripsi. Tiket aktif otomatis setelah pembayaran dikonfirmasi.
    </p>

    @endif
</div>

<script>
function updateSelection() {
    document.querySelectorAll('.payment-option').forEach(label => {
        const radio = label.querySelector('input[type=radio]');
        if (radio.checked) {
            label.classList.add('border-blue-500', 'bg-blue-50');
            label.classList.remove('border-gray-200');
        } else {
            label.classList.remove('border-blue-500', 'bg-blue-50');
            label.classList.add('border-gray-200');
        }
    });
}

// Set initial state on load
document.addEventListener('DOMContentLoaded', updateSelection);
</script>
@endsection