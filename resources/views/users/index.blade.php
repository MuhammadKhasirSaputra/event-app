@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Pengguna')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Manajemen Pengguna</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola akun admin dan operator sistem</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn-gradient flex items-center gap-2 text-sm">
        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-users text-blue-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</div>
        <div class="text-sm text-gray-500">Total Pengguna</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-shield-halved text-purple-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalAdmins }}</div>
        <div class="text-sm text-gray-500">Admin</div>
    </div>
    <div class="card p-5">
        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mb-3">
            <i class="fa-solid fa-user-tie text-green-500"></i>
        </div>
        <div class="text-2xl font-bold text-gray-900">{{ $totalOperators }}</div>
        <div class="text-sm text-gray-500">Operator</div>
    </div>
</div>

{{-- Search & Filter --}}
<div class="card p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-center">
        <div class="flex-1 min-w-[220px] relative">
            <i class="fa-solid fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
            <input name="search" value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="w-full border border-gray-200 rounded-xl pl-9 pr-4 py-2.5 text-sm outline-none focus:border-blue-500">
        </div>
        <div class="flex gap-2">
            @foreach(['Semua', 'admin', 'operator'] as $role)
            <button type="submit" name="role" value="{{ $role }}"
                class="px-4 py-2 rounded-full text-sm font-medium border transition-all
                {{ request('role', 'Semua') === $role
                    ? 'bg-blue-600 text-white border-blue-600'
                    : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400' }}">
                {{ ucfirst($role) }}
            </button>
            @endforeach
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-500 border-b border-gray-100">
                    <th class="px-5 py-3 font-medium">Pengguna</th>
                    <th class="px-5 py-3 font-medium">Email</th>
                    <th class="px-5 py-3 font-medium">Role</th>
                    <th class="px-5 py-3 font-medium">Bergabung</th>
                    <th class="px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">{{ $user->name }}</div>
                                @if($user->id === auth()->id())
                                    <div class="text-xs text-blue-500 font-medium">Anda</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-gray-500">{{ $user->email }}</td>
                    <td class="px-5 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $user->role === 'admin'
                                ? 'bg-purple-100 text-purple-700'
                                : 'bg-green-100 text-green-700' }}">
                            <i class="fa-solid {{ $user->role === 'admin' ? 'fa-shield-halved' : 'fa-user-tie' }} mr-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('users.edit', $user) }}"
                                class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-100 transition-colors">
                                <i class="fa-solid fa-pen mr-1"></i>Edit
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 bg-red-50 text-red-500 rounded-lg text-xs font-semibold hover:bg-red-100 transition-colors">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-16 text-center text-gray-400">
                        <i class="fa-solid fa-users text-4xl mb-3 block"></i>
                        <p class="font-medium">Belum ada pengguna</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
</div>

@endsection