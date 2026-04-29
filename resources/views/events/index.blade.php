@extends('layouts.app')
@section('title', 'Acara')
@section('page-title', 'Acara')

@section('content')
<div class="flex items-start justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Acara Kampus</h2>
        <p class="text-gray-500 text-sm mt-1">Telusuri dan kelola semua acara kampus</p>
    </div>
    <a href="{{ route('events.create') }}" class="btn-gradient flex items-center gap-2 text-sm">
        <i class="fa-solid fa-plus"></i> Buat Acara
    </a>
</div>

<!-- Search + Filter -->
<form method="GET" class="flex flex-wrap gap-3 mb-6 items-center">
    <div class="flex-1 min-w-[240px] relative">
        <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
        <input name="search" value="{{ request('search') }}" placeholder="Cari acara..."
            class="w-full border border-gray-200 rounded-xl pl-9 pr-4 py-2.5 text-sm outline-none focus:border-blue-500">
    </div>
    <div class="flex gap-2 flex-wrap">
        @foreach(['Semua', 'Konferensi', 'Workshop', 'Seminar', 'Karir', 'Sosial'] as $cat)
        <button type="submit" name="category" value="{{ $cat }}"
            class="px-4 py-2 rounded-full text-sm font-medium border transition-all
            {{ request('category', 'Semua') === $cat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400' }}">
            {{ $cat }}
        </button>
        @endforeach
    </div>
</form>

<!-- Events Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($events as $event)
    @php
        $count = $event->approvedBookingsCount();
        $pct = $event->max_participants > 0 ? min(100, round($count / $event->max_participants * 100)) : 0;
        $catClass = 'cat-' . strtolower($event->category);
        $statusClass = $event->status === 'Aktif' ? 'status-aktif' : ($event->status === 'Akan Datang' ? 'status-akan-datang' : 'status-selesai');
    @endphp
    <div class="card overflow-hidden">
        <div class="relative h-44 bg-gradient-to-br from-blue-400 to-purple-500 overflow-hidden">
            @if($event->image)
                {{-- Fix: use Storage facade to generate correct URL --}}
                <img src="{{ Storage::url($event->image) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $event->name }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="w-full h-full hidden items-center justify-center opacity-30">
                    <i class="fa-regular fa-image text-white text-5xl"></i>
                </div>
            @else
                <div class="w-full h-full flex items-center justify-center opacity-30">
                    <i class="fa-regular fa-image text-white text-5xl"></i>
                </div>
            @endif
            <div class="absolute top-3 left-3">
                <span class="category-badge {{ $catClass }} bg-white/90 backdrop-blur-sm">{{ $event->category }}</span>
            </div>
            <div class="absolute top-3 right-3">
                <span class="status-badge {{ $statusClass }}">{{ $event->status }}</span>
            </div>
        </div>
        <div class="p-4">
            <h3 class="font-bold text-gray-900 text-base mb-3">{{ $event->name }}</h3>
            <div class="space-y-1.5 text-sm text-gray-500 mb-3">
                <div class="flex items-center gap-2"><i class="fa-regular fa-calendar w-4"></i> {{ $event->event_date->format('d F Y') }}</div>
                <div class="flex items-center gap-2"><i class="fa-regular fa-clock w-4"></i> {{ substr($event->start_time,0,5) }} - {{ substr($event->end_time,0,5) }}</div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-location-dot w-4"></i> {{ $event->location }}</div>
            </div>
            <div class="flex items-center justify-between text-sm text-gray-500 mb-1">
                <div class="flex items-center gap-1"><i class="fa-solid fa-users text-xs"></i> Peserta</div>
                <span>{{ $count }}/{{ $event->max_participants }}</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5 mb-4">
                <div class="progress-bar" style="width: {{ $pct }}%"></div>
            </div>
            <!-- Action buttons: Detail, Edit, Delete -->
            <div class="flex gap-2">
                <a href="{{ route('events.show', $event) }}"
                   class="flex-1 btn-primary text-center text-sm py-2">
                    <i class="fa-solid fa-eye mr-1"></i>Detail
                </a>
                <a href="{{ route('events.edit', $event) }}"
                   class="px-3 py-2 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-pen"></i>
                </a>
                <form action="{{ route('events.destroy', $event) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus acara \'{{ $event->name }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-3 py-2 border border-red-200 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition-colors">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="lg:col-span-3 text-center py-16 text-gray-400">
        <i class="fa-regular fa-calendar-xmark text-5xl mb-3 block"></i>
        <p>Belum ada acara ditemukan</p>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $events->links() }}</div>
@endsection