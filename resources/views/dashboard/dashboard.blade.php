@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="card p-5">
        <div class="flex items-start justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa-regular fa-calendar text-blue-500 text-lg"></i>
            </div>
            <span class="text-green-500 text-sm font-semibold">+12%</span>
        </div>
        <div class="text-3xl font-bold text-gray-900 mb-1">{{ $totalEvents }}</div>
        <div class="text-sm text-gray-500">Total Acara</div>
    </div>
    <div class="card p-5">
        <div class="flex items-start justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center">
                <i class="fa-solid fa-users text-purple-500 text-lg"></i>
            </div>
            <span class="text-green-500 text-sm font-semibold">+23%</span>
        </div>
        <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($totalParticipants) }}</div>
        <div class="text-sm text-gray-500">Total Peserta</div>
    </div>
    <div class="card p-5">
        <div class="flex items-start justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center">
                <i class="fa-solid fa-ticket text-orange-500 text-lg"></i>
            </div>
            <span class="text-green-500 text-sm font-semibold">+8%</span>
        </div>
        <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($activeBookings) }}</div>
        <div class="text-sm text-gray-500">Pemesanan Aktif</div>
    </div>
    <div class="card p-5">
        <div class="flex items-start justify-between mb-4">
            <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center">
                <i class="fa-solid fa-arrow-trend-up text-green-500 text-lg"></i>
            </div>
            <span class="text-green-500 text-sm font-semibold">+18%</span>
        </div>
        <div class="text-2xl font-bold text-gray-900 mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="text-sm text-gray-500">Pendapatan</div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="card p-6 lg:col-span-2">
        <h3 class="font-bold text-gray-900 mb-4">Tren Bulanan</h3>
        <canvas id="trendChart" height="120"></canvas>
    </div>
    <div class="card p-6">
        <h3 class="font-bold text-gray-900 mb-4">Jenis Acara</h3>
        <canvas id="categoryChart" height="200"></canvas>
        <div class="mt-4 space-y-2" id="category-legend"></div>
    </div>
</div>

<!-- Recent Events Table -->
<div class="card p-6">
    <h3 class="font-bold text-gray-900 mb-4">Acara Terbaru</h3>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 border-b border-gray-100">
                <th class="pb-3 font-medium">Nama Acara</th>
                <th class="pb-3 font-medium">Tanggal</th>
                <th class="pb-3 font-medium">Peserta</th>
                <th class="pb-3 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentEvents as $event)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="py-4 font-medium text-gray-800">{{ $event->name }}</td>
                <td class="py-4 text-gray-500">{{ $event->event_date->format('d M Y') }}</td>
                <td class="py-4 text-gray-700">{{ $event->approvedBookingsCount() }}</td>
                <td class="py-4">
                    @php $s = $event->status; @endphp
                    <span class="status-badge {{ $s === 'Aktif' ? 'status-aktif' : ($s === 'Akan Datang' ? 'status-akan-datang' : 'status-selesai') }}">
                        {{ $s }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const monthlyData = @json($monthlyData);
const categories = @json($categories);

// Trend Chart
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Pemesanan',
            data: monthlyData.map(d => d.bookings),
            borderColor: '#f97316',
            backgroundColor: 'rgba(249,115,22,0.08)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#f97316',
            pointRadius: 5,
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
});

// Category Chart
const catColors = { 'Konferensi': '#3b82f6', 'Workshop': '#8b5cf6', 'Seminar': '#f97316', 'Karir': '#eab308', 'Sosial': '#22c55e' };
const catLabels = Object.keys(categories);
const catData = Object.values(categories);
const catTotal = catData.reduce((a, b) => a + b, 0);

new Chart(document.getElementById('categoryChart'), {
    type: 'pie',
    data: {
        labels: catLabels,
        datasets: [{ data: catData, backgroundColor: catLabels.map(l => catColors[l] || '#94a3b8'), borderWidth: 0 }]
    },
    options: { plugins: { legend: { display: false } } }
});

const legendEl = document.getElementById('category-legend');
catLabels.forEach((label, i) => {
    const pct = catTotal > 0 ? Math.round(catData[i] / catTotal * 100) : 0;
    legendEl.innerHTML += `<div class="flex items-center justify-between text-sm"><div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full inline-block" style="background:${catColors[label] || '#94a3b8'}"></span><span class="text-gray-600">${label}</span></div><span class="font-semibold text-gray-700">${pct}%</span></div>`;
});
</script>
@endpush