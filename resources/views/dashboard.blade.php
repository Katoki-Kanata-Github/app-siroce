@extends('layouts.app')
@section('header', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 py-8 px-4">

    <!-- WELCOME + TANGGAL -->
    <div class="max-w-7xl mx-auto mb-10 text-center">
        <h1 class="text-5xl md:text-3xl font-reguler text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-700 mb-3">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>
        <p class="text-sm text-gray-700">
            {{ now()->translatedFormat('l, d F Y') }} • Role: 
            <span class="px-4 py-2 rounded-full text-white font-reguler
                @if(auth()->user()->role == 'admin') bg-red-600
                @elseif(auth()->user()->role == 'keuangan') bg-amber-600
                @else bg-gray-600 @endif">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </p>
        <p class="text-gray-600 mt-2">Sistem Informasi Rekomendasi Digital TVRI</p>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">

        <!-- 1. Total Kategori -->
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['total_kategori']) }}</p>
                    <p class="text-lg opacity-90">Kategori</p>
                </div>
                <i class="fas fa-th-large text-6xl opacity-40"></i>
            </div>
        </div>

        <!-- 2. Total Rak -->
        <div class="bg-gradient-to-br from-blue-500 to-cyan-600 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['total_rak']) }}</p>
                    <p class="text-lg opacity-90">Rak</p>
                </div>
                <i class="fas fa-box-open text-6xl opacity-40"></i>
            </div>
        </div>

        <!-- 3. Total Folder -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['total_folder']) }}</p>
                    <p class="text-lg opacity-90">Folder</p>
                </div>
                <i class="fas fa-folder-open text-6xl opacity-40"></i>
            </div>
        </div>

        <!-- 4. Total Dokumen -->
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['total_dokumen']) }}</p>
                    <p class="text-lg opacity-90">Dokumen</p>
                </div>
                <i class="fas fa-file-pdf text-6xl opacity-40"></i>
            </div>
        </div>

        <!-- 5. Dokumen Bulan Ini -->
        <div class="bg-gradient-to-br from-pink-500 to-rose-600 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['dokumen_bulan_ini']) }}</p>
                    <p class="text-lg opacity-90">Bulan Ini</p>
                </div>
                <i class="fas fa-calendar-check text-6xl opacity-40"></i>
            </div>
        </div>

        <!-- 6. Belum Ada PDF (PERINGATAN!) -->
        <div class="bg-gradient-to-br from-red-600 to-pink-700 text-white p-6 rounded-3xl shadow-2xl transform hover:scale-105 transition ring-4 ring-red-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-4xl font-bold">{{ number_format($stats['belum_ada_pdf']) }}</p>
                    <p class="text-lg opacity-90">Belum Upload PDF</p>
                </div>
                <i class="fas fa-exclamation-triangle text-6xl opacity-40"></i>
            </div>
        </div>

    </div>

    <!-- TOMBOL UTAMA + 10 DOKUMEN TERBARU -->
    <div class="max-w-7xl mx-auto mt-12 grid lg:grid-cols-3 gap-10">

        <!-- TOMBOL MULAI PENGARSIPAN -->
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan') 
        <div class="lg:col-span-1">
            <a href="{{ route('pengarsipan') }}"
               class="block bg-gradient-to-r from-indigo-600 to-purple-700 hover:from-indigo-700 hover:to-purple-800 text-white rounded-3xl shadow-2xl p-4 text-center transform hover:scale-105 transition-all duration-500 group">
                <i class="fas fa-arrow-right text-6xl mb-6 group-hover:translate-x-4 transition"></i>
                <h3 class="text-2xl font-reguler">Mulai Input Pengarsipan</h3>
                <p class="text-lg mt-4 opacity-90">UP Bendahara • PNBP • SPM • Laporan Keuangan</p>
            </a>
        </div>
        @endif

        <!-- 10 DOKUMEN TERBARU -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-2xl p-8">
            <h3 class="text-3xl font-bold text-gray-800 mb-8 flex items-center gap-4">
                <i class="fas fa-clock text-indigo-600 text-4xl"></i>
                10 Dokumen Terbaru
            </h3>
            <div class="space-y-4 max-h-96 overflow-y-auto">
                @forelse($recent_docs as $doc)
                    <div class="flex items-center justify-between p-5 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl hover:shadow-lg transition">
                        <div class="flex items-center gap-5">
                            @if($doc->file_path)
                                <i class="fas fa-file-pdf text-4xl text-red-600"></i>
                            @else
                                <i class="fas fa-file-times text-4xl text-gray-400"></i>
                            @endif
                            <div>
                                <p class="font-bold text-gray-800">{{ Str::limit($doc->uraian ?: 'Tanpa Uraian', 50) }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $doc->folder->rak->category->name ?? 'Kategori' }} → 
                                    {{ $doc->folder->rak->name ?? 'Rak' }} → 
                                    {{ $doc->folder->name ?? 'Folder' }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-indigo-600 font-medium">
                                {{ $doc->uploader?->name ?? 'Unknown' }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $doc->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-12 text-xl">Belum ada dokumen</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection