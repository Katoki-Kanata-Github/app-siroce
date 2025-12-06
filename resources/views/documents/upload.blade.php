@extends('layouts.app')
@section('header', 'Upload Dokumen — ' . $folder->name)

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden mt-5">
    <!-- Header Hijau Cantik -->
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-4 text-center">
        <h1 class="text-2xl font-bold flex items-center justify-center gap-4">
            <i class="fas fa-cloud-upload-alt text-3xl"></i>
            Upload Dokumen Arsip
        </h1>
        <p class="text-lg mt-3 opacity-90">Folder: {{ $folder->name }} • Rak {{ $folder->rak->name }} ({{ $folder->rak->year }})</p>
    </div>

    <div class="p-10">
        <form action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            <input type="hidden" name="folder_id" value="{{ $folder->id }}">

            <div>
                <label class="block text-lg font-bold text-gray-700 mb-4">Judul Dokumen <span class="text-red-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: SPM Gaji Bulan Januari 2025"
                       class="input input-bordered w-full h-16 text-lg">
            </div>
        

            <!-- Metadata Utama (4 kolom) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <input type="text" name="kode_klasifikasi" placeholder="Kode Klasifikasi" class="input input-bordered">
                <input type="text" name="indeks1" placeholder="Indeks 1" class="input input-bordered">
                <input type="text" name="indeks2" placeholder="Indeks 2" class="input input-bordered">
                <input type="text" name="no_item" placeholder="No Item Arsip" class="input input-bordered">
            </div>

            <!-- Uraian -->
            <div class="mb-4">
                <label for="uraian" class="block font-medium text-sm text-gray-700">Uraian <span class="text-red-500">*</span></label>
                <textarea 
                    name="uraian" 
                    id="uraian" 
                    required 
                    rows="2" 
                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">{{ old('uraian') }}</textarea>
                @error('uraian') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- Anggaran -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    @include('documents.components.input-field', ['name' => 'realisasi_anggaran', 'label' => 'Realisasi Anggaran', 'type' => 'number'])
                    @include('documents.components.input-field', ['name' => 'tanggal_terima', 'label' => 'Tanggal Terima', 'type' => 'date'])
                    @include('documents.components.input-field', ['name' => 'jumlah', 'label' => 'Jumlah Halaman', 'type' => 'number'])
            </div>

            <!-- SPM/SP2D -->
            <div class="bg-amber-50 p-8 rounded-2xl border border-amber-300">
                <h3 class="font-bold text-amber-800 mb-6 text-xl">Informasi SPM / SP2D</h3>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <input type="text" name="nomor_spm" placeholder="Nomor SPM" class="input input-bordered">
                    <input type="text" name="nomor_sp2d" placeholder="Nomor SP2D" class="input input-bordered">
                    <input type="text" name="nilai_sp2d" placeholder="Nilai SP2D (Rp)" class="input input-bordered">
                    <input type="text" name="unit_pengolah_arsip" placeholder="Unit Pengolahan Arsip" class="input input-bordered">
                </div>
            </div>

            <!-- Retensi -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @include('documents.components.input-field', ['name' => 'retensi_aktif', 'label' => 'Retensi Arsip Aktif', 'type' => 'number', 'required' => true])
                @include('documents.components.input-field', ['name' => 'retensi_inaktif', 'label' => 'Retensi Arsip Inaktif', 'type' => 'number', 'required' => true])
                @include('documents.components.select-field', [
                            'name' => 'nasib_akhir', 
                            'label' => 'Nasib Akhir Arsip',
                            'options' => [
                                'permanen' => 'Permanen', 
                                'musnah' => 'Musnah', 
                                'dinilai' => 'Dinilai Kembali'
                            ]
                        ])
                {{-- Klasifikasi Keamanan (SELECT) --}}
                @include('documents.components.select-field', [
                    'name' => 'klasifikasi_keamanan', 
                    'label' => 'Klasifikasi Keamanan',
                    'options' => [
                        'biasa' => 'Biasa', 
                        'terbatas' => 'Terbatas', 
                        'sangat_terbatas' => 'Sangat Terbatas'
                    ]
                ])
            </div>

            <textarea name="keterangan" placeholder="Keterangan tambahan (opsional)" class="textarea textarea-bordered w-full h-10"></textarea>

            <!-- File & Judul -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-gray-50 p-6 rounded-2xl border-2 border-dashed border-gray-300">
                    <label class="block text-lg font-bold text-gray-700 mb-4">File PDF <span class="text-red-500">*</span></label>
                    <input type="file" name="file" accept=".pdf" required 
                           class="file-input file-input-bordered file-input-lg w-full">
                </div>
            </div>  

            <!-- Tombol -->
            <div class="flex justify-center gap-8 pt-8">
                <button type="submit" class="bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white px-16 py-5 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition duration-300">
                    <i class="fas fa-save mr-4"></i> Upload & Simpan
                </button>
                <a href="{{ route('folder.show', $folder) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-16 py-5 rounded-2xl font-bold text-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection