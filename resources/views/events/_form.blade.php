{{-- resources/views/events/_form.blade.php --}}

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Acara</label>
    <input type="text" name="name" value="{{ old('name', isset($event) ? $event?->name : '') }}"
        placeholder="Contoh: Seminar Nasional Teknologi 2025"
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('name') border-red-400 @enderror">
    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
    <textarea name="description" rows="3"
        placeholder="Deskripsi singkat tentang acara..."
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 resize-none @error('description') border-red-400 @enderror">{{ old('description', isset($event) ? $event?->description : '') }}</textarea>
    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
        <select name="category"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('category') border-red-400 @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach(['Konferensi', 'Workshop', 'Seminar', 'Karir', 'Sosial'] as $cat)
                <option value="{{ $cat }}" {{ old('category', isset($event) ? $event?->category : '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status</label>
        <select name="status"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('status') border-red-400 @enderror">
            <option value="">-- Pilih Status --</option>
            @foreach(['Akan Datang', 'Aktif', 'Selesai'] as $st)
                <option value="{{ $st }}" {{ old('status', isset($event) ? $event?->status : '') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Acara</label>
        <input type="date" name="event_date" value="{{ old('event_date', isset($event) ? $event?->event_date?->format('Y-m-d') : '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('event_date') border-red-400 @enderror">
        @error('event_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jam Mulai</label>
        <input type="time" name="start_time" value="{{ old('start_time', isset($event) ? $event?->start_time : '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('start_time') border-red-400 @enderror">
        @error('start_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jam Selesai</label>
        <input type="time" name="end_time" value="{{ old('end_time', isset($event) ? $event?->end_time : '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('end_time') border-red-400 @enderror">
        @error('end_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Lokasi</label>
    <input type="text" name="location" value="{{ old('location', isset($event) ? $event?->location : '') }}"
        placeholder="Contoh: Aula Gedung A, Kampus Utama"
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('location') border-red-400 @enderror">
    @error('location')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Maksimum Peserta</label>
    <input type="number" name="max_participants" value="{{ old('max_participants', isset($event) ? $event?->max_participants : '') }}"
        placeholder="Contoh: 200" min="1"
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('max_participants') border-red-400 @enderror">
    @error('max_participants')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Tiket Reguler (Rp)</label>
        <input type="number" name="ticket_price_regular" value="{{ old('ticket_price_regular', isset($event) ? $event?->ticket_price_regular : '') }}"
            placeholder="0" min="0"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('ticket_price_regular') border-red-400 @enderror">
        @error('ticket_price_regular')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Tiket VIP (Rp)</label>
        <input type="number" name="ticket_price_vip" value="{{ old('ticket_price_vip', isset($event) ? $event?->ticket_price_vip : '') }}"
            placeholder="0" min="0"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('ticket_price_vip') border-red-400 @enderror">
        @error('ticket_price_vip')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
        Gambar Acara <span class="text-gray-400 font-normal">(opsional, maks 2MB)</span>
    </label>
    @if(isset($event) && $event?->image)
        <div class="mb-2">
            <img src="{{ Storage::url($event->image) }}" alt="Gambar saat ini" class="h-24 rounded-xl object-cover">
            <p class="text-xs text-gray-400 mt-1">Gambar saat ini. Upload baru untuk mengganti.</p>
        </div>
    @endif
    <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp"
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('image') border-red-400 @enderror">
    @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>