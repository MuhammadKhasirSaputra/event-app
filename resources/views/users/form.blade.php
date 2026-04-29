@extends('layouts.app')
@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-title', 'Pengguna')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-blue-600 text-sm hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Pengguna
        </a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">
            {{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
        </h2>
    </div>

    <div class="card p-6">
        <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}"
              method="POST" class="space-y-5">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name ?? '') }}"
                    placeholder="Nama lengkap pengguna"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email ?? '') }}"
                    placeholder="email@kampus.ac.id"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 @error('email') border-red-400 @enderror">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="admin" class="sr-only peer"
                            {{ old('role', $user->role ?? 'operator') === 'admin' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 rounded-xl p-4 peer-checked:border-purple-500 peer-checked:bg-purple-50 transition-all">
                            <i class="fa-solid fa-shield-halved text-purple-500 mb-2 block"></i>
                            <div class="font-semibold text-gray-800 text-sm">Admin</div>
                            <div class="text-xs text-gray-500 mt-1">Akses penuh ke semua fitur</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="operator" class="sr-only peer"
                            {{ old('role', $user->role ?? '') === 'operator' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 rounded-xl p-4 peer-checked:border-green-500 peer-checked:bg-green-50 transition-all">
                            <i class="fa-solid fa-user-tie text-green-500 mb-2 block"></i>
                            <div class="font-semibold text-gray-800 text-sm">Operator</div>
                            <div class="text-xs text-gray-500 mt-1">Akses scan tiket & pemesanan</div>
                        </div>
                    </label>
                </div>
                @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Password
                    @if(isset($user))
                        <span class="text-gray-400 font-normal">(kosongkan jika tidak ingin mengubah)</span>
                    @endif
                </label>
                <div class="relative">
                    <input type="password" name="password" id="pw"
                        placeholder="{{ isset($user) ? '••••••••' : 'Minimal 8 karakter' }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm outline-none focus:border-blue-500 @error('password') border-red-400 @enderror">
                    <button type="button" onclick="togglePw('pw','pw-ic')"
                        class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i id="pw-ic" class="fa-regular fa-eye"></i>
                    </button>
                </div>
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="pw2"
                        placeholder="Ulangi password"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm outline-none focus:border-blue-500">
                    <button type="button" onclick="togglePw('pw2','pw2-ic')"
                        class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i id="pw2-ic" class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-{{ isset($user) ? 'floppy-disk' : 'user-plus' }}"></i>
                    {{ isset($user) ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
                </button>
                <a href="{{ route('users.index') }}"
                    class="flex-1 text-center py-2.5 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors font-medium">
                    Batal
                </a>
            </div>
        </form>

        {{-- Danger zone untuk edit --}}
        @if(isset($user) && $user->id !== auth()->id())
        <div class="mt-6 pt-6 border-t border-gray-100">
            <p class="text-sm text-gray-500 mb-3">Zona Berbahaya</p>
            <form action="{{ route('users.destroy', $user) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $user->name }}?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-xl text-sm font-semibold hover:bg-red-100 transition-colors">
                    <i class="fa-solid fa-trash"></i> Hapus Pengguna Ini
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

<script>
function togglePw(id, iconId) {
    const el = document.getElementById(id);
    const ic = document.getElementById(iconId);
    el.type = el.type === 'password' ? 'text' : 'password';
    ic.className = el.type === 'password' ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
}
</script>
@endsection