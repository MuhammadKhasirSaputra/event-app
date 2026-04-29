@extends('layouts.app')
@section('title', 'Bayar via Midtrans')
@section('page-title', 'Pembayaran')

@section('content')
<div class="max-w-lg mx-auto">

    {{-- Header --}}
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">Pembayaran Online</h2>
        <p class="text-gray-500 text-sm">Klik tombol di bawah untuk membuka jendela pembayaran</p>
    </div>

    {{-- Order Summary --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-gray-400 text-sm">Kode Pembayaran</span>
                <span class="font-mono text-sm font-semibold text-gray-700 bg-gray-100 px-3 py-1 rounded-lg">{{ $payment->payment_code }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400 text-sm">Acara</span>
                <span class="font-semibold text-gray-800 text-sm text-right max-w-[200px]">{{ $booking->event->name }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400 text-sm">Peserta</span>
                <span class="font-semibold text-gray-800 text-sm">{{ $booking->participant_name }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-400 text-sm">Jenis Tiket</span>
                <span class="font-semibold text-gray-800 text-sm">{{ $booking->ticket_type }}</span>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                <span class="font-semibold text-gray-800">Total</span>
                <span class="font-bold text-xl text-blue-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Batas Waktu --}}
    @if($payment->expires_at)
    <div class="flex items-center gap-3 bg-yellow-50 border border-yellow-200 rounded-xl px-4 py-3 mb-4">
        <i class="fa-solid fa-clock text-yellow-500 text-lg flex-shrink-0"></i>
        <div>
            <div class="font-semibold text-yellow-800 text-sm">Batas Waktu Pembayaran</div>
            <div class="text-yellow-700 text-xs mt-0.5">{{ $payment->expires_at->format('d M Y, H:i') }}</div>
        </div>
    </div>
    @endif

    {{-- Tombol Bayar --}}
    <button id="pay-button"
            class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-bold py-3.5 rounded-xl transition-all text-base shadow-sm mb-3">
        <i class="fa-solid fa-credit-card"></i> Bayar Sekarang
    </button>

    <div class="text-center mb-4">
        <a href="{{ route('payments.show', $booking) }}"
           class="text-gray-400 hover:text-gray-600 text-sm transition-colors">
            <i class="fa-solid fa-arrow-left mr-1 text-xs"></i>Ganti metode pembayaran
        </a>
    </div>

    {{-- Metode tersedia --}}
    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 text-center">
        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wide mb-3">Metode Pembayaran Tersedia</p>
        <div class="flex flex-wrap gap-2 justify-center">
            @foreach([
                ['QRIS',        'bg-gray-100 text-gray-700 border-gray-200'],
                ['GoPay',       'bg-green-50 text-green-700 border-green-200'],
                ['OVO',         'bg-purple-50 text-purple-700 border-purple-200'],
                ['Dana',        'bg-blue-50 text-blue-700 border-blue-200'],
                ['ShopeePay',   'bg-orange-50 text-orange-700 border-orange-200'],
                ['LinkAja',     'bg-red-50 text-red-700 border-red-200'],
                ['BCA',         'bg-blue-50 text-blue-800 border-blue-200'],
                ['Mandiri',     'bg-yellow-50 text-yellow-800 border-yellow-200'],
                ['BRI',         'bg-blue-50 text-blue-900 border-blue-200'],
                ['BNI',         'bg-orange-50 text-orange-800 border-orange-200'],
                ['Kartu Kredit','bg-gray-100 text-gray-700 border-gray-200'],
            ] as [$label, $cls])
            <span class="text-xs font-medium px-2.5 py-1 rounded-lg border {{ $cls }}">{{ $label }}</span>
            @endforeach
        </div>
    </div>

    {{-- Security note --}}
    <p class="text-center text-gray-400 text-xs mt-4 flex items-center justify-center gap-1.5">
        <i class="fa-solid fa-shield-halved"></i>
        Transaksi diproses aman oleh Midtrans
    </p>

</div>

{{-- Midtrans Snap JS --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {
    window.snap.pay('{{ $payment->midtrans_snap_token }}', {
        onSuccess: function(result) {
            window.location.href = '{{ route('payments.midtrans-finish', $booking) }}?result=' + btoa(JSON.stringify(result));
        },
        onPending: function(result) {
            window.location.href = '{{ route('payments.midtrans-finish', $booking) }}?result=' + btoa(JSON.stringify(result));
        },
        onError: function(result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
        },
        onClose: function() {}
    });
});
</script>
@endsection