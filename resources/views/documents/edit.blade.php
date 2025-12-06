@extends('layouts.app')
@section('header', 'Edit Dokumen Arsip')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden mt-5">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-600 to-orange-700 text-white p-4 text-center">
                <h1 class="text-3xl font-bold flex items-center justify-center gap-4">
                    <i class="fas fa-edit text-3xl"></i>
                    Edit Dokumen Arsip
                </h1>
                <p class="text-lg mt-3">Folder: {{ $document->folder->name }}</p>
            </div>

            <div class="p-10">
                <form action="{{ route('document.update', $document) }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Dokumen <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $document->title) }}" required
                               class="input input-bordered w-full">
                    </div>

                    <!-- Metadata sama persis kayak upload -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <input type="text" name="kode_klasifikasi" value="{{ old('kode_klasifikasi', $document->kode_klasifikasi) }}" placeholder="Kode Klasifikasi" class="input input-bordered">
                        <input type="text" name="indeks1" value="{{ old('indeks1', $document->indeks1) }}" placeholder="Indeks 1" class="input input-bordered">
                        <input type="text" name="indeks2" value="{{ old('indeks2', $document->indeks2) }}" placeholder="Indeks 2" class="input input-bordered">
                        <input type="text" name="no_item" value="{{ old('no_item', $document->no_item) }}" placeholder="No Item" class="input input-bordered">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <textarea name="uraian" placeholder="Uraian Informasi Arsip" class="textarea textarea-bordered h-28" rows="3">{{ old('uraian', $document->uraian) }}</textarea>
                        <div class="space-y-4">
                            <input type="text" name="realisasi_anggaran" value="{{ old('realisasi_anggaran', $document->realisasi_anggaran) }}" placeholder="Realisasi Anggaran (Rp)" class="input input-bordered w-full">
                            <input type="date" name="tanggal_terima" value="{{ old('tanggal_terima', $document->tanggal_terima) }}" class="input input-bordered w-full">
                        </div>
                    </div>

                    <div class="bg-amber-50 p-6 rounded-xl border border-amber-200">
                        <h4 class="font-bold text-amber-800 mb-4">Informasi SPM / SP2D</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="text" name="nomor_spm" value="{{ old('nomor_spm', $document->nomor_spm) }}" placeholder="Nomor SPM" class="input input-bordered">
                            <input type="text" name="nomor_sp2d" value="{{ old('nomor_sp2d', $document->nomor_sp2d) }}" placeholder="Nomor SP2D" class="input input-bordered">
                            <input type="text" name="nilai_sp2d" value="{{ old('nilai_sp2d', $document->nilai_sp2d) }}" placeholder="Nilai SP2D (Rp)" class="input input-bordered">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <input type="number" name="retensi_aktif" value="{{ old('retensi_aktif', $document->retensi_aktif) }}" placeholder="Retensi Aktif (thn)" class="input input-bordered">
                        <input type="number" name="retensi_inaktif" value="{{ old('retensi_inaktif', $document->retensi_inaktif) }}" placeholder="Retensi Inaktif (thn)" class="input input-bordered">
                        <input type="text" name="nasib_akhir_arsip" value="{{ old('nasib_akhir_arsip', $document->nasib_akhir_arsip) }}" placeholder="Musnah / Simpan" class="input input-bordered">
                        <input type="text" name="klasifikasi_keamanan" value="{{ old('klasifikasi_keamanan', $document->klasifikasi_keamanan) }}" placeholder="Rahasia / Umum" class="input input-bordered">
                    </div>

                    <textarea name="keterangan" placeholder="Keterangan tambahan" class="textarea textarea-bordered w-full h-28">{{ old('keterangan', $document->keterangan) }}</textarea>

                    <!-- File Baru & Judul -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ganti File PDF (kosongkan jika tidak diganti)</label>
                            <input type="file" name="file" accept=".pdf" class="file-input file-input-bordered file-input-warning w-full">
                        </div>
                    </div>

                    <!-- File PDF Saat Ini -->
                    <div class="bg-blue-50 p-6 rounded-xl border border-blue-200 mb-8">
                        <p class="font-bold text-blue-800 mb-3">File Saat Ini:</p>
                        <a href="{{ Storage::url($document->file_path) }}" target="_blank" 
                           class="text-blue-600 hover:underline font-semibold">
                            <i class="fas fa-file-pdf mr-2"></i>{{ $document->file_name ?? 'Dokumen.pdf' }}
                        </a>
                        <p class="text-sm text-gray-600 mt-2">Upload file baru jika ingin mengganti</p>
                    </div>

                    <div class="flex justify-center gap-6 pt-6">
                        <button type="submit" class="bg-gradient-to-r from-amber-600 to-orange-700 hover:from-amber-700 hover:to-orange-800 text-white px-12 py-4 rounded-xl font-bold text-lg shadow-lg transition">
                            <i class="fas fa-save mr-3"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('folder.show', $document->folder_id) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-12 py-4 rounded-xl font-bold text-lg transition">
                            Batal
                        </a>
                    </div>

                    

                </form>
            </div>
        </div>
    </div>
</div>
@endsection