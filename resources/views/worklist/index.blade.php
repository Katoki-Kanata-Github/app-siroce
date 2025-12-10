@extends('layouts.app')
@section('header', 'Work List Verifikasi Keuangan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 py-12 px-6">
    <div class="max-w-7xl mx-auto">

        <!-- HEADER MEWAH -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-700 mb-6">
                <i class="fas fa-clipboard-check mr-6"></i>
                Work List Verifikasi
            </h1>
            <p class="text-lg text-gray-700">
                Total pengajuan masuk: 
                <span class="font-bold text-amber-700">{{ $pengajuan->count() }}</span>
            </p>
        </div>

        <!-- DAFTAR PENGAJUAN MASUK -->
        <div class="grid gap-8">
            @forelse($pengajuan as $pengajuan)
                <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-amber-200 hover:shadow-3xl transition-all duration-500">
                    <!-- Header kartu -->
                    <div class="bg-gradient-to-r from-amber-600 to-orange-700 text-white p-2 px-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold">{{ $pengajuan->nama_kegiatan }}</h3>
                                <div class="flex items-center gap-6 mt-3 text-sm">
                                    <span class="opacity-90">
                                        <i class="fas fa-user mr-2"></i>
                                        {{ $pengajuan->user->name }}
                                    </span>
                                    <span class="opacity-90">
                                        <i class="fas fa-building mr-2"></i>
                                        {{ Str::title(str_replace('_', ' ', $pengajuan->divisi)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm opacity-90">{{ $pengajuan->created_at->format('d M Y H:i') }}</p>
                                <span class="inline-block mt-3 px-3 py-1 rounded-lg font-medium text-sm
                                    @if($pengajuan->status === 'pending') bg-white/30
                                    @elseif($pengajuan->status === 'approved') bg-emerald-400
                                    @else bg-red-400 @endif">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Body kartu -->
                    <div class="p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-6">
                                @if($pengajuan->file_pdf)
                                    <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank"
                                       class="bg-gradient-to-r from-cyan-600 to-blue-700 hover:from-cyan-700 hover:to-blue-800 text-white text-sm px-4 py-2 rounded-lg shadow-2xl transition transform hover:scale-105">
                                        <i class="fas fa-file-pdf text-lg mr-3"></i>Buka PDF
                                    </a>
                                @endif

                                @if($pengajuan->status === 'pending')
                                    <a href="{{ route('worklist.verifikasi', $pengajuan) }}"
                                       class="bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white text-sm px-4 py-2 rounded-lg shadow-2xl transition transform hover:scale-105">
                                        <i class="fas fa-clipboard-check text-lg mr-3"></i>
                                        Verifikasi 18 Item
                                    </a>
                                @else
                                    <button disabled class="bg-gray-500 text-white px-4 py-2 rounded-xl font-bold text-xl cursor-not-allowed opacity-70">
                                        <i class="fas fa-check-double mr-4"></i>
                                        Sudah Diverifikasi
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-32 bg-white/50 backdrop-blur-xl rounded-3xl border-4 border-dashed border-amber-300">
                    <i class="fas fa-thumbs-up text-9xl text-emerald-500 mb-8"></i>
                    <p class="text-4xl font-bold text-gray-800">Semua pengajuan sudah selesai!</p>
                    <p class="text-xl text-gray-600 mt-4">Tidak ada tugas verifikasi saat ini</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection