@extends('layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex items-start justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Manajemen Pembayaran</h2>
            <p class="text-gray-500 text-sm mt-1">Monitor semua transaksi pembayaran</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-money-bill text-blue-500"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalPayments }}</div>
            <div class="text-sm text-gray-500">Total Transaksi</div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-circle-check text-green-500"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalLunas }}</div>
            <div class="text-sm text-gray-500">Dibayar</div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-clock text-orange-500"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalMenunggu }}</div>
            <div class="text-sm text-gray-500">Menunggu</div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-coins text-emerald-500"></i>
            </div>
            <div class="text-lg font-bold text-gray-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-500">Total Pendapatan</div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[220px] relative">
                <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                <input name="search" value="{{ request('search') }}"
                    placeholder="Cari kode pembayaran / tiket / nama..."
                    class="w-full border border-gray-200 rounded-xl pl-9 pr-4 py-2.5 text-sm outline-none focus:border-blue-500">
            </div>
            <div class="flex gap-2 flex-wrap">
                @foreach(['Semua', 'Menunggu', 'Dibayar', 'Gagal'] as $s)
                <button type="submit" name="status" value="{{ $s }}"
                    class="px-4 py-2 rounded-full text-sm font-medium border transition-all
                    {{ request('status', 'Semua') === $s
                        ? 'bg-blue-600 text-white border-blue-600'
                        : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400' }}">
                    {{ $s }}
                </button>
                @endforeach
            </div>
            <div class="flex gap-2">
                @foreach(['Semua', 'midtrans', 'manual'] as $m)
                <button type="submit" name="method" value="{{ $m }}"
                    class="px-3 py-2 rounded-full text-xs font-medium border transition-all
                    {{ request('method', 'Semua') === $m
                        ? 'bg-gray-800 text-white border-gray-800'
                        : 'bg-white text-gray-600 border-gray-200 hover:border-gray-400' }}">
                    {{ $m === 'midtrans' ? 'Online' : ($m === 'manual' ? 'Manual' : 'Semua Metode') }}
                </button>
                @endforeach
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-left text-gray-500 border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Kode</th>
                        <th class="px-5 py-3 font-medium">Peserta</th>
                        <th class="px-5 py-3 font-medium">Acara</th>
                        <th class="px-5 py-3 font-medium">Metode</th>
                        <th class="px-5 py-3 font-medium">Nominal</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="font-mono text-xs font-semibold text-blue-600">{{ $payment->payment_code }}</div>
                            <div class="text-xs text-gray-400">{{ $payment->created_at->format('d M Y') }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-gray-800">{{ $payment->booking->participant_name }}</div>
                            <div class="text-xs text-gray-400 font-mono">{{ $payment->booking->ticket_code }}</div>
                        </td>
                        <td class="px-5 py-4 text-gray-700 text-xs">{{ $payment->booking->event->name ?? '-' }}</td>
                        <td class="px-5 py-4">
                            @if($payment->method === 'midtrans')
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    <i class="fa-solid fa-bolt mr-1"></i>Online
                                </span>
                                @if($payment->midtrans_payment_type)
                                <div class="text-xs text-gray-400 mt-1">{{ $payment->midtrans_payment_type }}</div>
                                @endif
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    <i class="fa-solid fa-building-columns mr-1"></i>Manual
                                </span>
                                @if($payment->manual_bank_name)
                                <div class="text-xs text-gray-400 mt-1">{{ $payment->manual_bank_name }}</div>
                                @endif
                            @endif
                        </td>
                        <td class="px-5 py-4 font-semibold text-gray-800">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4">
                            @php
                                $sc = [
                                    'Dibayar'     => 'bg-green-100 text-green-700',
                                    'Menunggu'    => 'bg-yellow-100 text-yellow-700',
                                    'Gagal'       => 'bg-red-100 text-red-700',
                                    'Kedaluwarsa' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sc[$payment->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex gap-1.5 items-center flex-wrap">

                                {{-- Lihat bukti transfer (manual) --}}
                                @if($payment->method === 'manual' && $payment->manual_proof)
                                <a href="{{ asset('storage/' . $payment->manual_proof) }}" target="_blank"
                                   title="Lihat bukti transfer"
                                   class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-600 rounded-lg text-xs hover:bg-gray-200 transition-colors">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                @endif

                                {{-- Tombol Konfirmasi: tampil untuk semua metode yang Menunggu --}}
                                @if($payment->status === 'Menunggu')
                                <form action="{{ route('payments.confirm-manual', $payment->booking) }}" method="POST">
                                    @csrf
                                    <button title="Konfirmasi pembayaran"
                                            class="flex items-center gap-1 px-2.5 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-semibold transition-colors">
                                        <i class="fa-solid fa-check"></i> Konfirmasi
                                    </button>
                                </form>
                                <form action="{{ route('payments.reject-manual', $payment->booking) }}" method="POST">
                                    @csrf
                                    <button title="Tolak pembayaran"
                                            class="w-8 h-8 flex items-center justify-center bg-red-100 hover:bg-red-200 text-red-600 rounded-lg text-xs transition-colors">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                                @endif

                                {{-- Link ke detail booking --}}
                                <a href="{{ route('bookings.show', $payment->booking) }}"
                                   title="Lihat detail booking"
                                   class="w-8 h-8 flex items-center justify-center bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg text-xs transition-colors">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-16 text-center text-gray-400">
                            <i class="fa-solid fa-money-bill text-4xl mb-3 block"></i>
                            <p>Belum ada data pembayaran</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection