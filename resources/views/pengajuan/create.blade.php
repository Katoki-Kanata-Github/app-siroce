{{-- resources/views/pengajuan/create.blade.php --}}
@extends('layouts.app')
@section('header', 'Ajukan Pengajuan Baru')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-purple-100 py-12 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-emerald-700 text-white py-4 px-6 text-center">
                <h1 class="text-xl font-bold flex items-center justify-center gap-4">
                    <i class="fas fa-paper-plane text-3xl mr-4"></i>
                    Ajukan Pengajuan Baru
                </h1>
                <p class="text-lg opacity-90">Lengkapi data dengan benar & upload dokumen pendukung</p>
            </div>

            <div class="p-10">
                <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <!-- NAMA KEGIATAN -->
                    <div>
                        <label class="block text-lg font-bold text-gray-700 mb-3">
                            <i class="fas fa-building mr-3 text-indigo-600"></i>
                            Nama Kegiatan / Berkas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_kegiatan" required placeholder="Contoh: Produksi Program Berita Malam"
                               class="input input-bordered w-full h-10 text-lg">
                    </div>
                    <!-- PILIH DIVISI -->
                    <div>
                        <label class="block text-lg font-bold text-gray-700 mb-3">
                            <i class="fas fa-building mr-3 text-indigo-600"></i>
                            Divisi<span class="text-red-500">*</span>
                        </label>
                        <select name="divisi" required class="select select-bordered w-full h-10 text-lg">
                            <option value="" disabled selected>Pilih Divisi</option>
                            <option value="program">Program</option>
                            <option value="berita">Berita</option>
                            <option value="teknik">Teknik</option>
                            <option value="kmb">KMB</option>
                            <option value="promo">Promo</option>
                            <option value="ummum">Umum</option>
                            <option value="tata_usaha">Tata Usaha</option>
                            <option value="pengembangan_usaha">Pengembangan Usaha</option>
                        </select>
                    </div>

                    <!-- UPLOAD FILE PDF -->
                    <div class="bg-red-50 p-8 rounded-2xl border-2 border-dashed border-red-300">
                        <label class="block text-lg font-bold text-gray-800 mb-6">
                            <i class="fas fa-file-pdf mr-3 text-red-600"></i>
                            Upload Dokumen Pendukung (PDF)
                        </label>
                        <input type="file" name="file_pdf" accept=".pdf" required 
                               class="file-input file-input-bordered file-input-error w-full h-12">
                        <p class="text-sm text-gray-mt-3 text-gray-600">
                            <i class="fas fa-info-circle"></i> Maksimal 20MB • Hanya format PDF
                        </p>
                    </div>

                    <!-- TOMBOL SUBMIT -->
                    <div class="flex justify-center gap-6 pt-6">
                        <button type="submit" 
                            class="bg-gradient-to-r from-emerald-600 to-cyan-700 hover:from-emerald-700 hover:to-cyan-800 text-white px-6 py-2 rounded-xl text-xl font-reguler shadow-2xl transform hover:scale-105 transition-all duration-500">
                        <i class="fas fa-paper-plane mr-4"></i>
                        Kirim Pengajuan
                        </button>
                        <a href="{{ route('pengajuan.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-xl font-reguler text-xl transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection