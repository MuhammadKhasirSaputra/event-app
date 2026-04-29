@extends('layouts.app')
@section('title', 'Tambah Pemesanan')
@section('page-title', 'Pemesanan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('bookings.index') }}" class="text-blue-600 text-sm hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Pemesanan
        </a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">Tambah Pemesanan Baru</h2>
    </div>

    <div class="card p-6">
        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Pilih Acara -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Acara</label>
                <select name="event_id" id="event_id" onchange="updatePrice()"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('event_id') border-red-400 @enderror">
                    <option value="">-- Pilih Acara --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}"
                            data-regular="{{ $event->ticket_price_regular }}"
                            data-vip="{{ $event->ticket_price_vip }}"
                            {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->name }} ({{ $event->event_date->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Nama & Telepon -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Peserta</label>
                    <input type="text" name="participant_name" value="{{ old('participant_name') }}"
                        placeholder="Nama lengkap peserta"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('participant_name') border-red-400 @enderror">
                    @error('participant_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor Telepon</label>
                    <input type="text" name="participant_phone" value="{{ old('participant_phone') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('participant_phone') border-red-400 @enderror">
                    @error('participant_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Peserta</label>
                <input type="email" name="participant_email" value="{{ old('participant_email') }}"
                    placeholder="email@contoh.com"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('participant_email') border-red-400 @enderror">
                @error('participant_email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Jenis Tiket -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Tiket</label>
                <div class="grid grid-cols-2 gap-3">
                    <label id="opt-reguler"
                        class="border-2 border-blue-500 bg-blue-50 rounded-xl p-4 cursor-pointer transition-all">
                        <input type="radio" name="ticket_type" value="Reguler" class="sr-only"
                            {{ old('ticket_type', 'Reguler') === 'Reguler' ? 'checked' : '' }}
                            onchange="selectTicket('Reguler')">
                        <div class="font-semibold text-gray-800">Reguler</div>
                        <div class="text-sm text-gray-500 mt-1" id="price-reguler">Pilih acara dulu</div>
                    </label>
                    <label id="opt-vip"
                        class="border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-purple-400 transition-all">
                        <input type="radio" name="ticket_type" value="VIP" class="sr-only"
                            {{ old('ticket_type') === 'VIP' ? 'checked' : '' }}
                            onchange="selectTicket('VIP')">
                        <div class="font-semibold text-gray-800">VIP</div>
                        <div class="text-sm text-gray-500 mt-1" id="price-vip">Pilih acara dulu</div>
                    </label>
                </div>
                @error('ticket_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-ticket"></i> Buat Pemesanan
                </button>
                <a href="{{ route('bookings.index') }}"
                    class="flex-1 text-center py-2.5 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}

function updatePrice() {
    const select = document.getElementById('event_id');
    const opt = select.options[select.selectedIndex];
    const regular = opt.dataset.regular;
    const vip = opt.dataset.vip;

    if (regular !== undefined && regular !== '') {
        document.getElementById('price-reguler').textContent = formatRupiah(regular);
        document.getElementById('price-vip').textContent = formatRupiah(vip);
    } else {
        document.getElementById('price-reguler').textContent = 'Pilih acara dulu';
        document.getElementById('price-vip').textContent = 'Pilih acara dulu';
    }
}

function selectTicket(type) {
    document.getElementById('opt-reguler').className =
        'border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-blue-400 transition-all';
    document.getElementById('opt-vip').className =
        'border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-purple-400 transition-all';

    if (type === 'Reguler') {
        document.getElementById('opt-reguler').className =
            'border-2 border-blue-500 bg-blue-50 rounded-xl p-4 cursor-pointer transition-all';
    } else {
        document.getElementById('opt-vip').className =
            'border-2 border-purple-500 bg-purple-50 rounded-xl p-4 cursor-pointer transition-all';
    }
}

window.addEventListener('DOMContentLoaded', function () {
    updatePrice();
    const oldType = '{{ old('ticket_type', 'Reguler') }}';
    if (oldType) selectTicket(oldType);
});
</script>
@endsection