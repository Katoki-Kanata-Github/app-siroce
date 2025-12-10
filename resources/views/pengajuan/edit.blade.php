{{-- resources/views/pengajuan/edit.blade.php --}}
@extends('layouts.app')
@section('header', 'Edit Pengajuan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100 py-12 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-600 to-orange-700 text-white py-4 px-6 text-center">
                <h1 class="text-2xl font-bold flex items-center justify-center gap-4">
                    <i class="fas fa-edit text-3xl mr-4"></i>
                    Edit Pengajuan
                </h1>
                <p class="text-lg opacity-90">Status saat ini: 
                    <span class="font-reguler">{{ ucfirst($pengajuan->status) }}</span>
                </p>
            </div>

            <div class="p-10">
                @if($pengajuan->status !== 'pending')
                    <div class="bg-red-100 border-2 border-red-300 text-red-800 p-6 rounded-2xl text-center mb-8">
                        <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
                        <p class="text-xl font-bold">Pengajuan sudah diverifikasi!</p>
                        <p>Tidak bisa diedit lagi.</p>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('pengajuan.index') }}" class="btn btn-gray px-10 py-4 text-xl">
                            Kembali ke Daftar
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('pengajuan.update', $pengajuan) }}" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- NAMA KEGIATAN -->
                        <div>
                            <label class="block text-lg font-bold text-gray-800 mb-3">
                                <i class="fas fa-file-signature mr-3 text-indigo-600"></i>
                                Nama Kegiatan
                            </label>
                            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $pengajuan->nama_kegiatan) }}" 
                                   required placeholder="Contoh: Peliputan Hari Kemerdekaan 2025"
                                   class="input input-bordered w-full h-10 text-lg">
                        </div>

                        <!-- PILIH DIVISI -->
                        <div>
                            <label class="block text-lg font-bold text-gray-800 mb-6">
                                <i class="fas fa-building mr-3 text-indigo-600"></i>
                                Divisi
                            </label>
                            <select name="divisi" required class="select select-bordered w-full h-11 text-lg font-reguler bg-white">
                                <option value="" disabled>Pilih Divisi</option>
                                @foreach(['program', 'berita', 'teknik', 'kmb', 'promo', 'umum', 'tata_usaha', 'pengembangan_usaha'] as $div)
                                    <option value="{{ $div }}" {{ old('divisi', $pengajuan->divisi) == $div ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $div)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- FILE PDF SAAT INI + GANTI FILE -->
                        <div class="bg-gradient-to-r from-red-50 to-pink-50 p-8 rounded-2xl border-2 border-dashed border-red-300">
                            <label class="block text-lg font-bold text-gray-800 mb-6">
                                <i class="fas fa-file-pdf mr-3 text-red-600"></i>
                                File PDF Saat Ini
                            </label>
                            @if($pengajuan->file_pdf)
                                <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank"
                                   class="inline-flex items-center gap-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-xl font-reguler shadow-lg transition mb-6">
                                    <i class="fas fa-eye text-lg"></i>
                                    Lihat File Saat Ini
                                </a>
                                <p class="text-sm text-gray-600">Upload file baru jika ingin mengganti</p>
                            @else
                                <p class="text-gray-600 italic">Belum ada file PDF</p>
                            @endif

                            <div class="mt-6">
                                <label class="block text-lg font-bold text-gray-800 mb-4">
                                    Ganti File PDF (kosongkan jika tidak diganti)
                                </label>
                                <input type="file" name="file_pdf" accept=".pdf" 
                                       class="file-input file-input-bordered file-input-error w-full h-12">
                            </div>
                        </div>

                        <!-- TOMBOL -->
                        <div class="flex justify-center gap-6 pt-6">
                            <button type="submit" 
                                    class="bg-gradient-to-r from-amber-600 to-orange-700 hover:from-amber-700 hover:to-orange-800 text-white px-6 py-2 rounded-xl text-xl font-reguler shadow-2xl transform hover:scale-105 transition-all duration-500">
                                <i class="fas fa-save mr-4"></i>
                                Update Pengajuan
                            </button>
                            <a href="{{ route('pengajuan.index') }}" 
                               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-xl text-xl font-reguler transition">
                                Batal
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection