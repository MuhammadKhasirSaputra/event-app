@extends('layouts.app')
@section('title', 'Pemesanan')
@section('page-title', 'Pemesanan')

@section('content')

<!-- Header -->
<div class="flex items-start justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Pemesanan Tiket</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola semua pemesanan tiket acara</p>
    </div>
    <a href="{{ route('bookings.create') }}" class="btn-gradient flex items-center gap-2 text-sm">
        <i class="fa-solid fa-plus"></i> Tambah Pemesanan
    </a>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-ticket text-blue-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalBookings }}</div>
        <div class="text-sm text-gray-500">Total Pemesanan</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-circle-check text-green-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $approved }}</div>
        <div class="text-sm text-gray-500">Disetujui</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-clock text-orange-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $pending }}</div>
        <div class="text-sm text-gray-500">Menunggu</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-circle-xmark text-red-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $rejected }}</div>
        <div class="text-sm text-gray-500">Ditolak</div>
    </div>
</div>

<!-- Filter & Search -->
<div class="card p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-center">
        <div class="flex-1 min-w-[220px] relative">
            <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
            <input name="search" value="{{ request('search') }}"
                placeholder="Cari kode tiket / peserta / acara..."
                class="w-full border border-gray-200 rounded-xl pl-9 pr-4 py-2.5 text-sm outline-none focus:border-blue-500">
        </div>
        <div class="flex gap-2 flex-wrap">
            @foreach(['Semua', 'Menunggu', 'Disetujui', 'Ditolak'] as $s)
            <button type="submit" name="status" value="{{ $s }}"
                class="px-4 py-2 rounded-full text-sm font-medium border transition-all
                {{ request('status', 'Semua') === $s
                    ? 'bg-blue-600 text-white border-blue-600'
                    : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400' }}">
                {{ $s }}
            </button>
            @endforeach
        </div>
    </form>
</div>

<!-- Table -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500 border-b border-gray-100">
                    <th class="px-5 py-3 font-medium">Kode Tiket</th>
                    <th class="px-5 py-3 font-medium">Peserta</th>
                    <th class="px-5 py-3 font-medium">Acara</th>
                    <th class="px-5 py-3 font-medium">Jenis Tiket</th>
                    <th class="px-5 py-3 font-medium">Harga</th>
                    <th class="px-5 py-3 font-medium">Tanggal</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium">Pembayaran</th>
                    <th class="px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">

                    <td class="px-5 py-4 font-mono text-xs font-semibold text-blue-600">
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="hover:underline hover:text-blue-800 transition-colors">
                            {{ $booking->ticket_code }}
                        </a>
                    </td>

                    <td class="px-5 py-4">
                        <div class="font-medium text-gray-800">{{ $booking->participant_name }}</div>
                        <div class="text-xs text-gray-400">{{ $booking->participant_email }}</div>
                        <div class="text-xs text-gray-400">{{ $booking->participant_phone }}</div>
                    </td>

                    <td class="px-5 py-4 text-gray-700">{{ $booking->event->name ?? '-' }}</td>

                    <td class="px-5 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            {{ $booking->ticket_type === 'VIP'
                                ? 'bg-purple-100 text-purple-700'
                                : 'bg-gray-100 text-gray-600' }}">
                            {{ $booking->ticket_type }}
                        </span>
                    </td>

                    <td class="px-5 py-4 text-gray-700">
                        Rp {{ number_format($booking->price, 0, ',', '.') }}
                    </td>

                    <td class="px-5 py-4 text-gray-500">
                        {{ $booking->booking_date->format('d M Y') }}
                    </td>

                    <td class="px-5 py-4">
                        @php $st = $booking->status; @endphp
                        <span class="status-badge
                            {{ $st === 'Disetujui' ? 'status-disetujui'
                                : ($st === 'Menunggu' ? 'status-menunggu' : 'status-ditolak') }}">
                            {{ $st }}
                        </span>
                    </td>

                    {{-- Kolom Pembayaran (BARU) --}}
                    <td class="px-5 py-4">
                        @php $ps = $booking->payment_status ?? 'Belum Bayar'; @endphp
                        @if($ps === 'Lunas')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <i class="fas fa-check mr-1"></i>Lunas
                            </span>
                        @elseif($ps === 'Menunggu Konfirmasi')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                <i class="fas fa-clock mr-1"></i>Menunggu
                            </span>
                        @elseif($ps === 'Gagal')
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">
                                <i class="fas fa-times mr-1"></i>Gagal
                            </span>
                        @else
                            <a href="{{ route('payments.show', $booking) }}"
                               class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors inline-flex items-center gap-1">
                                <i class="fas fa-credit-card"></i> Bayar
                            </a>
                        @endif
                    </td>

                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($booking->status === 'Menunggu')
                            <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-semibold hover:bg-green-600 transition-colors">
                                    <i class="fa-solid fa-check mr-1"></i>Setujui
                                </button>
                            </form>
                            <form action="{{ route('bookings.reject', $booking) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="px-3 py-1.5 bg-orange-500 text-white rounded-lg text-xs font-semibold hover:bg-orange-600 transition-colors">
                                    <i class="fa-solid fa-xmark mr-1"></i>Tolak
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST"
                                onsubmit="return confirm('Hapus pemesanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 bg-red-100 text-red-600 rounded-lg text-xs font-semibold hover:bg-red-200 transition-colors">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-16 text-center text-gray-400">
                        <i class="fa-solid fa-ticket text-4xl mb-3 block"></i>
                        <p class="font-medium mb-3">Belum ada data pemesanan</p>
                        <a href="{{ route('bookings.create') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                            <i class="fa-solid fa-plus"></i> Tambah Pemesanan Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
</div>
@endsection