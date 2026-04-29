@extends('layouts.app')
@section('title', 'Buat Acara')
@section('page-title', 'Acara')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-blue-600 text-sm hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Acara
        </a>
        <h2 class="text-2xl font-bold text-gray-900 mt-2">Buat Acara Baru</h2>
    </div>

    <div class="card p-6">
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @include('events._form', ['event' => null])
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 text-center">
                    <i class="fa-solid fa-plus mr-2"></i>Buat Acara
                </button>
                <a href="{{ route('events.index') }}"
                   class="flex-1 text-center py-2.5 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection