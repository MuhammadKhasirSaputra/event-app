@extends('layouts.app')
@section('title', 'Status Pembayaran')

@section('content')
<div class="container-fluid px-4" style="max-width: 560px; margin: 0 auto;">
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">

        @if($booking->payment_status === 'Lunas')
        <div class="mb-4">
            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-4 mb-3">
                <i class="fas fa-check-circle text-success" style="font-size:3rem;"></i>
            </div>
            <h3 class="fw-bold mb-1">Pembayaran Berhasil!</h3>
            <p class="text-muted">Tiket kamu sudah aktif dan siap digunakan</p>
        </div>

        <div class="border rounded-3 p-4 bg-light mb-4 text-start">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Kode Tiket</span>
                <span class="fw-semibold font-monospace text-primary">{{ $booking->ticket_code }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Acara</span>
                <span class="fw-semibold text-end" style="max-width:200px;">{{ $booking->event->name }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Peserta</span>
                <span class="fw-semibold">{{ $booking->participant_name }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Total Dibayar</span>
                <span class="fw-bold text-success">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('bookings.show', $booking) }}" class="btn btn-primary flex-grow-1 py-2">
                <i class="fas fa-qrcode me-2"></i>Lihat Tiket & QR
            </a>
            <a href="{{ route('bookings.ticket', $booking) }}" target="_blank" class="btn btn-outline-secondary py-2 px-3">
                <i class="fas fa-print"></i>
            </a>
        </div>

        @else
        <div class="mb-4">
            <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-4 mb-3">
                <i class="fas fa-clock text-warning" style="font-size:3rem;"></i>
            </div>
            <h3 class="fw-bold mb-1">Pembayaran Pending</h3>
            <p class="text-muted">Pembayaran kamu sedang diproses. Tiket akan aktif otomatis setelah dikonfirmasi.</p>
        </div>

        <a href="{{ route('payments.show', $booking) }}" class="btn btn-outline-primary w-100 py-2 mb-2">
            <i class="fas fa-sync me-2"></i>Cek Status Pembayaran
        </a>
        <a href="{{ route('bookings.index') }}" class="btn btn-light w-100 py-2">
            Kembali ke Pemesanan
        </a>
        @endif
    </div>
</div>
@endsection
