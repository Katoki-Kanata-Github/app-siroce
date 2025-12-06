@extends('layouts.app')
@section('header', 'Ajukan Pengajuan Baru')

@section('content')
<div class="max-w-7xl mx-auto py-10">
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bold mb-2">Nama Berkas</label>
                    <input type="text" name="nama_berkas" required class="input input-bordered w-full">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2">File PDF</label>
                    <input type="file" name="file_pdf" required class="file-input file-input-bordered w-full">
                </div>
                <button type="submit" class="btn btn-primary w-full">Ajukan Sekarang</button>
            </form>
        </div>
    </div>
</div>
@endsection