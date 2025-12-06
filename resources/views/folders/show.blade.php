@extends('layouts.app')
@section('header', '' . $folder->name)

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Daftar Dokumen -->
    <div class="bg-white rounded-2xl shadow-lg p-4 mb-8">
        <h3 class="text-1xl font-reguler text-gray-800 mb-3 flex items-center">
            <i class="fas fa-folder-open text-yellow-600 mr-3"></i>
            {{ $documents->count() }} Dokumen
        </h3>

        @if($documents->count() > 0)
        <div class="space-y-6">
            @foreach($documents as $document)
            <div class="bg-gray-300 rounded-2xl shadow-md hover:shadow-xl gap-10 transition-all duration-300 border border-gray-200 overflow-hidden">
                <div class="flex items-start gap-6 py-8 px-7">
    
                    <!-- IKON PDF (kiri besar) -->
                    <div class="flex-shrink-0">
                        @if($document->file_path && Storage::disk('public')->exists($document->file_path))
                            <a href="{{ route('document.download', $document) }}" 
                               class="block text-center group">
                                <i class="fas fa-file-pdf text-5xl text-red-600 group-hover:text-red-700 transition-all duration-200 group-hover:scale-110"></i>
                                <p class="text-xs font-medium text-gray-700 mt-3 truncate max-w-24">
                                    {{ Str::limit($document->file_name ?? 'Dokumen.pdf', 20) }}
                                </p>
                            </a>
                        @else
                            <div class="text-center">
                                <i class="fas fa-file-times text-7xl text-gray-400"></i>
                                <p class="text-xs font-medium text-gray-500 mt-3">
                                    Belum ada<br>file PDF
                                </p>
                            </div>
                        @endif
                    </div>

                        <!-- INFORMASI UTAMA (VERTIKAL DATAR) -->
                        <div class="flex-2 min-w-0 space-y-2">

                            <!-- 1. URAIAN DOKUMEN (JUDUL UTAMA) -->
                            <div>
                                <p class="text-lg font-reguler text-gray-900 leading-tight line-clamp-5">
                                    {{ $document->uraian ?: 'Tanpa Uraian' }}
                                </p>
                            </div>

                            <!-- 2. KODE KLASIFIKASI -->
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-semibold text-gray-600">Kode Klasifikasi:</span>
                                <span class="font-reguler text-indigo-700 text-lg">
                                    {{ $document->kode_klasifikasi ?: '-' }}
                                </span>
                            </div>

                             <!-- 3. NO ITEM -->
                             <div class="items-center gap-3 text-sm">
                                <span class="text-sm font-reguler text-gray-600">No item :</span>
                                <span class="font-reguler text-gray-600 text-sm">
                                    {{ $document->no_item ?: '-' }}
                                </span>
                            </div>

                            <!-- 4. INDEKS 1 & INDEKS 2 -->
                            <div class="flex items-center gap-6 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-600 font-medium">Indeks 1:</span>
                                    <span class="font-reguler text-gray-800">{{ $document->indeks1 ?: '-' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-600 font-medium">Indeks 2:</span>
                                    <span class="font-reguler text-gray-800">{{ $document->indeks2 ?: '-' }}</span>
                                </div>
                            </div>

                            <!-- 5. TANGGAL TERIMA -->
                            <div class="flex items-center gap-3 text-sm">
                                <span class="text-gray-600 font-medium">Tanggal Terima:</span>
                                <span class="font-reguler text-gray-800">
                                    {{ $document->tanggal_terima ? \Carbon\Carbon::parse($document->tanggal_terima)->format('d F Y') : '-' }}
                                </span>
                            </div>

                            <!-- 6. UPLOADED BY -->
                            <div class="flex items-center gap-3 text-sm">
                                <span class="text-gray-600 font-medium">Diunggah oleh:</span>
                                <span class="font-bold text-emerald-700 capitalize">
                                    {{ $document->uploader?->name ?? 'Admin' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    • {{ $document->created_at?->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                            

                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan')
                            
                                {{-- <!-- Tombol Download -->
                                <div class="flex flex-col gap-3 ml-auto">
                                    <a href="{{ route('document.download', $document) }}" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-download"></i>
                                    </a> --}}

                                <div class="flex flex-col gap-3 ml-auto">
                                <!-- Tombol Mata -->
                                    <a href="{{ Storage::url($document->file_path) }}" target="_blank"
                                        class="bg-blue-500 hover:bg-blue-600 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                <!-- Tombol Edit -->
                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan')
                                    <a href="{{ route('document.edit', $document) }}" 
                                        class="bg-amber-500 hover:bg-amber-600 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif

                                <!-- Tombol Hapus -->
                                <form action="{{ route('document.destroy', $document) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus dokumen ini?')"
                                            class="bg-red-600 hover:bg-red-700 text-white p-3 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
            <div class="text-center py-20">
                <i class="fas fa-folder-open text-7xl text-gray-200 mb-6"></i>
                <p class="text-2xl text-gray-500">Belum ada dokumen di folder ini</p>
                <p class="text-gray-400 mt-3">Klik tombol hijau di atas untuk mengunggah dokumen pertama</p>
            </div>
        @endif
    </div>
</div>
@endsection