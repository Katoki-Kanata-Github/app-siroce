@extends('layouts.app')
@section('header', 'Pengajuan Saya')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-100 py-8 px-6">
    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-reguler text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-700 mb-2">
                Pengajuan Dokumen Digital
            </h1>
            <p class="text-xl text-gray-700">Divisi: <span class="font-reguler text-indigo-700">{{ Str::title(auth()->user()->role) }}</span></p>
        </div>

        <!-- Button Ajukan -->
        <div class="text-right mb-10">
            <a href="{{ route('pengajuan.create') }}" 
               class="inline-flex items-center gap-4 bg-gradient-to-r from-cyan-600 to-emerald-600 hover:from-cyan-700 hover:to-emerald-700 text-white px-4 py-2 rounded-xl text-lg font-reguler shadow-2xl transform hover:scale-105 transition-all duration-500">
                <i class="fas fa-plus-circle text-xl"></i>
                Ajukan
            </a>
        </div>

        <!-- Daftar Pengajuan -->
        <div class="grid gap-8">
            @forelse($pengajuan as $pengajuan)
                <div class ="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50 hover:shadow-3xl transition-all duration-500"> 
                    <a href="{{ route('pengajuan.show', $pengajuan) }}">
                    <div class="p-2">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-6">
                            
                                <!-- IKON STATUS -->
                                <div class="flex-shrink-0">
                                    @if($pengajuan->status === 'pending')
                                        <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-white text-3xl shadow-lg animate-pulse">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                    @elseif($pengajuan->status === 'approved')
                                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center text-white text-3xl shadow-lg">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-600 rounded-full flex items-center justify-center text-white text-3xl shadow-lg">
                                            <i class="fas fa-times-circle"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- INFO PENGAJUAN -->
                                <div>
                                    <h3 class="text-lg font-reguler text-gray-800">{{ $pengajuan->nama_kegiatan }}</h3>
                                    <p class="text-gray-600 text-sm mt-2">
                                        <i class="fas fa-calendar"></i> {{ $pengajuan->created_at->format('d M Y H:i') }}
                                    </p>
                                    <div class="flex items-center gap-6 mt-4">
                                        
                                        <span class="inline-flex items-center gap-2 px-2 py-2 rounded-full text-sm font-bold
                                            @if($pengajuan->status === 'pending') bg-amber-100 text-amber-800
                                            @elseif($pengajuan->status === 'approved') bg-emerald-100 text-emerald-800
                                            @else bg-red-100 text-red-800 @endif">
                                            <i class="fas fa-circle text-xs"></i>
                                            {{ ucfirst($pengajuan->status) }}
                                        </span>
                                        @if($pengajuan->keterangan)
                                            <p class="text-sm text-gray-600 italic">"{{ $pengajuan->keterangan }}"</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 mt-6">
                                <!--lihat-->
                                @if($pengajuan->file_pdf)
                                    <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank"
                                        class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                @endif

                                <!--edit-->
                                @if($pengajuan->status === 'pending')
                                    <a href="{{ route('pengajuan.edit', $pengajuan) }}" 
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                <!--hapus-->
                                <form action="{{ route('pengajuan.destroy', $pengajuan) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus pengajuan ini?')" 
                                            class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                    <span class="text-gray-500 font-medium">Tidak bisa diedit/dihapus (sudah diverifikasi)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
                </div>
            @empty
                <div class="text-center py-24">
                    <i class="fas fa-inbox text-9xl text-gray-300 mb-8"></i>
                    <p class="text-3xl font-bold text-gray-600">Belum ada pengajuan</p>
                    <p class="text-gray-500 mt-4 text-lg">Klik tombol di atas untuk memulai</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection