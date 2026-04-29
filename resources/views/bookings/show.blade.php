@extends('layouts.app')
@section('title', 'Detail Pemesanan')
@section('page-title', 'Detail Pemesanan')

@section('content')
<div class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Detail Pemesanan</h2>
            <div class="flex items-center gap-1.5 text-sm text-gray-400 mt-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <a href="{{ route('bookings.index') }}" class="hover:text-blue-600 transition-colors">Pemesanan</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="text-gray-600 font-mono font-medium">{{ $booking->ticket_code }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('bookings.ticket', $booking) }}" target="_blank"
               class="flex items-center gap-2 border border-gray-300 hover:border-gray-400 text-gray-600 hover:text-gray-800 text-sm font-medium px-4 py-2 rounded-xl transition-all">
                <i class="fa-solid fa-print text-xs"></i> Cetak Tiket
            </a>
            <a href="{{ route('bookings.index') }}"
               class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-all">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-5 text-sm">
        <i class="fa-solid fa-circle-check"></i>{{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- ── Kolom Kiri ─────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                @php
                    $statusConfig = [
                        'Menunggu'  => ['bg-yellow-100 text-yellow-700', 'fa-clock'],
                        'Disetujui' => ['bg-green-100 text-green-700',  'fa-circle-check'],
                        'Ditolak'   => ['bg-red-100 text-red-700',      'fa-circle-xmark'],
                        'Hadir'     => ['bg-blue-100 text-blue-700',    'fa-user-check'],
                    ];
                    [$badgeCls, $icon] = $statusConfig[$booking->status] ?? ['bg-gray-100 text-gray-700', 'fa-question'];
                @endphp
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs mb-1.5">Status Pemesanan</p>
                        <span class="inline-flex items-center gap-2 text-sm font-semibold px-3 py-1.5 rounded-lg {{ $badgeCls }}">
                            <i class="fa-solid {{ $icon }}"></i>{{ $booking->status }}
                        </span>
                    </div>
                    @if($booking->attended_at)
                    <div class="text-right">
                        <p class="text-gray-400 text-xs mb-1">Waktu Hadir</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $booking->attended_at->format('d M Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Info Acara --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                    <i class="fa-regular fa-calendar text-blue-500"></i>
                    <h6 class="font-semibold text-gray-800 text-sm">Info Acara</h6>
                </div>
                <div class="p-5">
                    <div class="mb-4">
                        <h4 class="font-bold text-gray-900 text-lg">{{ $booking->event->name }}</h4>
                        <span class="text-xs bg-gray-100 text-gray-600 border border-gray-200 px-2.5 py-1 rounded-lg font-medium mt-1 inline-block">
                            {{ $booking->event->category }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-calendar text-blue-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-0.5">Tanggal</p>
                                <p class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($booking->event->event_date)->translatedFormat('l, d F Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-clock text-blue-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-0.5">Waktu</p>
                                <p class="font-semibold text-gray-800 text-sm">{{ $booking->event->start_time }} – {{ $booking->event->end_time }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-location-dot text-blue-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-0.5">Lokasi</p>
                                <p class="font-semibold text-gray-800 text-sm">{{ $booking->event->location }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-user-tie text-blue-500 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs mb-0.5">Penyelenggara</p>
                                <p class="font-semibold text-gray-800 text-sm">{{ $booking->event->organizer }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info Peserta --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                    <i class="fa-solid fa-user text-blue-500"></i>
                    <h6 class="font-semibold text-gray-800 text-sm">Info Peserta</h6>
                </div>
                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Nama Lengkap</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $booking->participant_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Email</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $booking->participant_email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">No. Telepon</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $booking->participant_phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs mb-1">Tanggal Booking</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}</p>
                    </div>
                    @if(isset($booking->notes) && $booking->notes)
                    <div class="sm:col-span-2">
                        <p class="text-gray-400 text-xs mb-1">Catatan</p>
                        <p class="font-semibold text-gray-800 text-sm">{{ $booking->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Aksi (Menunggu) --}}
            @if($booking->status === 'Menunggu')
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                    <i class="fa-solid fa-gears text-blue-500"></i>
                    <h6 class="font-semibold text-gray-800 text-sm">Aksi</h6>
                </div>
                <div class="p-5 flex items-center gap-3">
                    <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                            <i class="fa-solid fa-check"></i> Setujui
                        </button>
                    </form>
                    <form action="{{ route('bookings.reject', $booking) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                            <i class="fa-solid fa-xmark"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Kolom Kanan: QR Code ────────────────────────── --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-20">
                <div class="bg-blue-600 px-5 py-3.5 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-qrcode text-white"></i>
                    <h6 class="font-semibold text-white text-sm">QR Code Tiket</h6>
                </div>
                <div class="p-5 flex flex-col items-center text-center">
                    <div class="bg-white border-2 border-gray-100 rounded-2xl p-3 shadow-sm mb-3">
                        {!! QrCode::size(180)->errorCorrection('H')->generate($booking->ticket_code) !!}
                    </div>

                    <p class="text-gray-400 text-xs mb-1">Kode Tiket</p>
                    <p class="font-bold text-blue-600 font-mono text-base mb-4">{{ $booking->ticket_code }}</p>

                    <div class="w-full bg-gray-50 rounded-xl border border-gray-100 p-3 mb-4 space-y-2 text-left">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">Nama</span>
                            <span class="text-gray-700 text-xs font-semibold">{{ Str::limit($booking->participant_name, 20) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">Acara</span>
                            <span class="text-gray-700 text-xs font-semibold">{{ Str::limit($booking->event->name, 18) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">Tanggal</span>
                            <span class="text-gray-700 text-xs font-semibold">{{ \Carbon\Carbon::parse($booking->event->event_date)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs">Tiket</span>
                            <span class="text-gray-700 text-xs font-semibold">{{ $booking->ticket_type }}</span>
                        </div>
                    </div>

                    <a href="{{ route('bookings.ticket', $booking) }}" target="_blank"
                       class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-all">
                        <i class="fa-solid fa-print"></i> Cetak / Download Tiket
                    </a>
                    <p class="text-gray-400 text-xs mt-3 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info"></i>
                        Tunjukkan QR ini saat check-in
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection