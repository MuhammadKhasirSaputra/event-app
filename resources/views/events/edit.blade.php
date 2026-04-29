@extends('layouts.app')
@section('title', 'Edit Acara')
@section('page-title', 'Acara')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-blue-600 text-sm hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Acara
        </a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">Edit Acara</h2>
    </div>

    <div class="card p-6">
        <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            @include('events._form', ['event' => $event])
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1">Simpan Perubahan</button>
                <a href="{{ route('events.index') }}" class="flex-1 text-center py-2.5 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors font-medium">Batal</a>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="mt-6 pt-6 border-t border-gray-100">
            <p class="text-sm text-gray-500 mb-3">Zona Berbahaya</p>
            <form action="{{ route('events.destroy', $event) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus acara ini? Semua data pemesanan terkait juga akan terhapus.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-xl text-sm font-semibold hover:bg-red-100 transition-colors">
                    <i class="fa-solid fa-trash"></i> Hapus Acara Ini
                </button>
            </form>
        </div>
    </div>
</div>
@endsection