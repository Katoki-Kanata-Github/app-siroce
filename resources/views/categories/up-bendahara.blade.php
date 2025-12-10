@extends('layouts.app')
@section('header', 'Manajemen Kategori Arsip')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-100 py-12 px-6">
    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-700 mb-4">
                Manajemen Kategori Arsip
            </h1>
            <p class="text-xl text-gray-700">Total: {{ $categories->count() }} kategori utama</p>
        </div>

        <!-- Tombol Tambah Kategori -->
        <div class="text-right mb-8">
            <a href="{{ route('categories.create') }}" 
               class="inline-flex items-center gap-4 bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white px-10 py-5 rounded-3xl text-2xl font-bold shadow-2xl transition transform hover:scale-105">
                <i class="fas fa-plus-circle"></i> Tambah Kategori
            </a>
        </div>

        <!-- Grid Kategori -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            @foreach($categories as $category)
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50 hover:shadow-3xl transition-all duration-500 group">
                    <div class="bg-gradient-to-br {{ $category->has_sub_category ? 'from-red-500 to-pink-600' : 'from-indigo-600 to-purple-700' }} text-white p-8 text-center">
                        <i class="fas fa-archive text-8xl mb-4 opacity-90 group-hover:scale-110 transition"></i>
                        <h3 class="text-3xl font-bold">{{ $category->name }}</h3>
                        @if($category->has_sub_category)
                            <p class="text-lg mt-3 opacity-90">Punya Sub Kategori</p>
                        @endif
                    </div>

                    <div class="p-6 space-y-4">
                        <a href="{{ route('categories.show', $category) }}" 
                           class="block text-center bg-gradient-to-r from-cyan-600 to-blue-700 hover:from-cyan-700 hover:to-blue-800 text-white py-4 rounded-2xl font-bold shadow-lg transition">
                            <i class="fas fa-eye mr-2"></i> Lihat Detail
                        </a>

                        <div class="flex gap-3">
                            <a href="{{ route('categories.edit', $category) }}" 
                               class="flex-1 text-center bg-amber-600 hover:bg-amber-700 text-white py-3 rounded-xl font-bold transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus kategori ini?')" 
                                        class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold transition">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection