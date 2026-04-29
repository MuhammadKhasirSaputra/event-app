@extends('layouts.app')
@section('title', 'Detail Acara')
@section('page-title', 'Detail Acara')

@section('content')
@php
    $eventDate   = \Carbon\Carbon::parse($event->event_date);
    $now         = now();
    if ($eventDate->isToday())       { $statusLabel = 'Aktif';       $statusCls = 'bg-emerald-100 text-emerald-700'; }
    elseif ($eventDate->isFuture())  { $statusLabel = 'Akan Datang'; $statusCls = 'bg-blue-100 text-blue-700'; }
    else                             { $statusLabel = 'Selesai';     $statusCls = 'bg-gray-100 text-gray-500'; }

    $total    = $event->bookings->count();
    $approved = $event->bookings->where('status','Disetujui')->count();
    $attended = $event->bookings->where('status','Hadir')->count();
    $pending  = $event->bookings->where('status','Menunggu')->count();
@endphp

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Detail Acara</h2>
            <div class="flex items-center gap-1.5 text-sm text-gray-400 mt-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <a href="{{ route('events.index') }}" class="hover:text-blue-600 transition-colors">Acara</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="text-gray-600 font-medium">{{ $event->name }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('events.edit', $event) }}"
               class="flex items-center gap-2 border border-gray-300 hover:border-gray-400 text-gray-600 text-sm font-medium px-4 py-2 rounded-xl transition-all">
                <i class="fa-solid fa-pen text-xs"></i> Edit
            </a>
            <a href="{{ route('events.index') }}"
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
        <div class="space-y-4">

            {{-- Cover Image --}}
            @if($event->image)
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                <img src="{{ asset('storage/' . $event->image) }}"
                     class="w-full h-48 object-cover" alt="{{ $event->name }}">
            </div>
            @endif

            {{-- Info Card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-bold text-gray-900 text-lg leading-snug">{{ $event->name }}</h3>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full flex-shrink-0 ml-2 {{ $statusCls }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <span class="inline-block text-xs bg-gray-100 text-gray-600 border border-gray-200 px-2.5 py-1 rounded-lg font-medium mb-4">
                    {{ $event->category }}
                </span>

                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar text-blue-500 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Tanggal</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $eventDate->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-clock text-blue-500 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Waktu</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $event->start_time }} – {{ $event->end_time }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-location-dot text-blue-500 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Lokasi</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $event->location }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-users text-blue-500 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Kapasitas</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $total }} / {{ $event->quota }} peserta</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ $approved }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">Disetujui</div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-emerald-600">{{ $attended }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">Hadir</div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-yellow-500">{{ $pending }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">Menunggu</div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-gray-700">{{ $total }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">Total</div>
                </div>
            </div>

            {{-- Deskripsi --}}
            @if($event->description)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100">
                    <h6 class="font-semibold text-gray-800 text-sm">Deskripsi</h6>
                </div>
                <div class="p-5">
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $event->description }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- ── Kolom Kanan: Daftar Peserta ─────────────────── --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                {{-- Header --}}
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-users text-blue-500"></i>
                        <h6 class="font-semibold text-gray-800 text-sm">Daftar Peserta</h6>
                    </div>
                    <span class="text-xs bg-gray-100 text-gray-600 border border-gray-200 px-2.5 py-1 rounded-lg font-medium">
                        {{ $total }} total
                    </span>
                </div>

                {{-- Filter tabs --}}
                <div class="flex gap-2 px-5 py-3 border-b border-gray-100 flex-wrap">
                    @foreach([
                        ['all',       'Semua',    $total,    'bg-blue-600 text-white',              'bg-white text-gray-500 border border-gray-200'],
                        ['Disetujui', 'Disetujui',$approved, 'bg-emerald-500 text-white',           'bg-white text-gray-500 border border-gray-200'],
                        ['Hadir',     'Hadir',    $attended, 'bg-blue-500 text-white',              'bg-white text-gray-500 border border-gray-200'],
                        ['Menunggu',  'Menunggu', $pending,  'bg-yellow-400 text-yellow-900',       'bg-white text-gray-500 border border-gray-200'],
                    ] as [$val, $label, $count, $activeCls, $inactiveCls])
                    <button class="filter-btn flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg transition-all {{ $val === 'all' ? $activeCls : $inactiveCls }}"
                            data-filter="{{ $val }}"
                            data-active="{{ $activeCls }}"
                            data-inactive="{{ $inactiveCls }}">
                        {{ $label }}
                        <span class="text-xs opacity-75">({{ $count }})</span>
                    </button>
                    @endforeach
                </div>

                {{-- Booking rows --}}
                <div>
                    @forelse($event->bookings as $booking)
                    @php
                        $bStatusCls = [
                            'Menunggu'  => 'bg-yellow-100 text-yellow-700',
                            'Disetujui' => 'bg-emerald-100 text-emerald-700',
                            'Ditolak'   => 'bg-red-100 text-red-700',
                            'Hadir'     => 'bg-blue-100 text-blue-700',
                        ][$booking->status] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <div class="booking-row flex items-start gap-4 px-5 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors"
                         data-status="{{ $booking->status }}">

                        {{-- QR mini --}}
                        <div class="flex-shrink-0 text-center">
                            <div class="bg-white border border-gray-200 rounded-xl p-2 shadow-sm inline-block">
                                {!! QrCode::size(60)->errorCorrection('M')->generate($booking->ticket_code) !!}
                            </div>
                            <div class="font-mono text-gray-400 mt-1.5" style="font-size:9px;">
                                {{ $booking->ticket_code }}
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2 mb-1.5">
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">{{ $booking->participant_name }}</p>
                                    <p class="text-gray-400 text-xs">{{ $booking->participant_email }}</p>
                                    @if($booking->participant_phone)
                                    <p class="text-gray-400 text-xs">{{ $booking->participant_phone }}</p>
                                    @endif
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full flex-shrink-0 {{ $bStatusCls }}">
                                    {{ $booking->status }}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-3 text-xs text-gray-400 mb-3">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-calendar text-gray-300"></i>
                                    Booking: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                </span>
                                @if($booking->attended_at)
                                <span class="flex items-center gap-1 text-emerald-500">
                                    <i class="fa-solid fa-user-check"></i>
                                    Hadir: {{ $booking->attended_at->format('d M Y, H:i') }}
                                </span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 flex-wrap">
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-colors">
                                    <i class="fa-solid fa-eye text-xs"></i> Detail
                                </a>
                                <a href="{{ route('bookings.ticket', $booking) }}" target="_blank"
                                   class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition-colors">
                                    <i class="fa-solid fa-print text-xs"></i> Tiket
                                </a>
                                @if($booking->status === 'Menunggu')
                                <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg transition-colors">
                                        <i class="fa-solid fa-check text-xs"></i> Setujui
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-16 text-gray-300">
                        <i class="fa-solid fa-users text-4xl mb-3 block"></i>
                        <p class="text-sm text-gray-400">Belum ada peserta yang mendaftar</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        // Reset all buttons
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.className = b.className.replace(b.dataset.active, '').trim();
            if (!b.className.includes(b.dataset.inactive.split(' ')[0])) {
                b.className += ' ' + b.dataset.inactive;
            }
        });

        // Activate clicked
        this.className = this.className.replace(this.dataset.inactive, '').trim();
        this.className += ' ' + this.dataset.active;

        const filter = this.dataset.filter;
        document.querySelectorAll('.booking-row').forEach(row => {
            row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
        });
    });
});
</script>
@endsection