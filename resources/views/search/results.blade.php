@extends('layouts.app')
@section('header', 'Hasil Pencarian')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-10 px-6">
    <div class="max-w-7xl mx-auto">

        <!-- HEADER HASIL -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl p-8 mb-8">
            <div class="flex items-center gap-4">
                <i class="fas fa-search text-4xl text-cyan-600"></i>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Hasil pencarian: 
                        <span class="text-cyan-600">"{{ $query ?: '—' }}"</span>
                    </h1>
                    <p class="text-gray-600">
                        Ditemukan <strong>{{ $documents->count() }}</strong> dokumen 
                        dalam <strong>{{ $time }} ms</strong>
                    </p>
                </div>
            </div>
        </div>

        <!-- LIST DOKUMEN -->
        @if($documents->count() > 0)
            <div class="space-y-6">
                @foreach($documents as $doc)
                    <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-200">
                        <div class="p-6 flex items-start gap-6">
                            <!-- IKON PDF -->
                            <div class="flex-shrink-0">
                                @if($doc->file_path)
                                    <a href="{{ route('document.download', $doc) }}" 
                                       class="block bg-red-100 p-4 rounded-2xl hover:bg-red-200 transition">
                                        <i class="fas fa-file-pdf text-5xl text-red-600"></i>
                                    </a>
                                @else
                                    <div class="bg-gray-100 p-4 rounded-2xl border-2 border-dashed border-gray-300">
                                        <i class="fas fa-file-times text-5xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- INFO DOKUMEN -->
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-800 mb-2">
                                    {{ $doc->uraian ?: 'Tanpa Uraian' }}
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                    <div><strong>Kode:</strong> {{ $doc->kode_klasifikasi ?: '-' }}</div>
                                    <div><strong>No Item:</strong> {{ $doc->no_item ?: '-' }}</div>
                                    <div><strong>Kategori:</strong> {{ $doc->folder->rak->category->name ?? '-' }}</div>
                                    <div><strong>Rak:</strong> {{ $doc->folder->rak->name ?? '-' }}</div>
                                    <div><strong>Folder:</strong> {{ $doc->folder->name ?? '-' }}</div>
                                    <div><strong>Tanggal:</strong> {{ $doc->tanggal_terima ? \Carbon\Carbon::parse($doc->tanggal_terima)->format('d/m/Y') : '-' }}</div>
                                </div>
                                <div class="mt-4 flex items-center gap-4 text-sm">
                                    <span class="text-indigo-600 font-medium">
                                        <i class="fas fa-user"></i> {{ $doc->uploader?->name ?? 'System' }}
                                    </span>
                                    <span class="text-gray-500">
                                        <i class="fas fa-clock"></i> {{ $doc->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            <!-- TOMBOL DOWNLOAD -->
                            <div class="ml-auto">
                                @if($doc->file_path)
                                    <a href="{{ route('document.download', $doc) }}" 
                                       class="bg-gradient-to-r from-cyan-600 to-emerald-600 hover:from-cyan-700 hover:to-emerald-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg transition transform hover:scale-105">
                                        <i class="fas fa-download mr-2"></i> Download
                                    </a>
                                @else
                                    <span class="text-red-600 font-medium">PDF belum diupload</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <i class="fas fa-search text-9xl text-gray-300 mb-6"></i>
                <p class="text-3xl text-gray-600 font-bold">Tidak ditemukan</p>
                <p class="text-gray-500 mt-2">Coba kata kunci lain, misal: <strong>SPM, UP Bendahara, 2025, KKP</strong></p>
            </div>
        @endif
    </div>
</div>
@endsection