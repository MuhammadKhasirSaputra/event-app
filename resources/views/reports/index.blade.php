@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')
<!-- Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fa-regular fa-calendar text-blue-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalEvents }}</div>
        <div class="text-sm text-gray-500">Total Acara</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-users text-purple-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ number_format($totalBookings) }}</div>
        <div class="text-sm text-gray-500">Total Pemesanan</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-arrow-trend-up text-green-500"></i>
        </div>
        <div class="text-xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="text-sm text-gray-500">Total Pendapatan</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-receipt text-orange-500"></i>
        </div>
        <div class="text-xl font-bold text-gray-900">Rp {{ number_format($avgPerBooking, 0, ',', '.') }}</div>
        <div class="text-sm text-gray-500">Rata-rata/Pemesanan</div>
    </div>
</div>

<!-- Filter & Export -->
<div class="flex flex-wrap gap-3 items-center justify-between mb-6">
    <form method="GET" class="flex gap-2 flex-wrap">
        @foreach(['Semua', 'Konferensi', 'Workshop', 'Seminar', 'Karir', 'Sosial'] as $cat)
        <button type="submit" name="category" value="{{ $cat }}"
            class="px-4 py-2 rounded-full text-sm font-medium border transition-all
            {{ request('category', 'Semua') === $cat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400' }}">
            {{ $cat }}
        </button>
        @endforeach
    </form>
    <div class="flex gap-2">
        <a href="{{ route('reports.export-excel') }}"
            class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition-colors">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </a>
        <a href="{{ route('reports.export-pdf') }}"
            class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-colors">
            <i class="fa-solid fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>

<!-- Table -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500 border-b border-gray-100">
                    <th class="px-5 py-3 font-medium">Nama Acara</th>
                    <th class="px-5 py-3 font-medium">Tanggal</th>
                    <th class="px-5 py-3 font-medium">Kategori</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium text-right">Pemesanan</th>
                    <th class="px-5 py-3 font-medium text-right">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                @php
                    $catClass = 'cat-' . strtolower($event->category);
                    $statusClass = $event->status === 'Aktif' ? 'status-aktif' : ($event->status === 'Akan Datang' ? 'status-akan-datang' : 'status-selesai');
                @endphp
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 font-medium text-gray-800">{{ $event->name }}</td>
                    <td class="px-5 py-4 text-gray-500">{{ $event->event_date->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <span class="category-badge {{ $catClass }}">{{ $event->category }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="status-badge {{ $statusClass }}">{{ $event->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-right font-semibold text-gray-700">{{ number_format($event->total_bookings) }}</td>
                    <td class="px-5 py-4 text-right font-semibold text-green-600">
                        Rp {{ number_format($event->total_revenue ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center text-gray-400">
                        <i class="fa-regular fa-file-lines text-4xl mb-3 block"></i>
                        Belum ada data laporan
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($events->count() > 0)
            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                <tr>
                    <td colspan="4" class="px-5 py-3 font-bold text-gray-700">Total</td>
                    <td class="px-5 py-3 text-right font-bold text-gray-700">{{ number_format($totalBookings) }}</td>
                    <td class="px-5 py-3 text-right font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection