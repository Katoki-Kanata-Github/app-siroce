@extends('layouts.app')
@section('header', 'Verifikasi Pengajuan: ' . $pengajuan->nama_berkas)

@section('content')
<div class="max-w-7xl mx-auto py-10">
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <h1 class="text-3xl font-bold mb-6">Verifikasi Dokumen</h1>
        <p class="mb-8">Dari: {{ $pengajuan->user->name }} ({{ $pengajuan->divisi }})</p>

        <form method="POST" action="{{ route('worklist.storeVerifikasi', $pengajuan) }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($checklist as $item)
                    <div class="p-4 border rounded-xl">
                        <p class="font-bold mb-2">{{ $item }}</p>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="checklist[{{ $item }}][lengkap]" 
                                       @checked($verifikasi->checklist[$item]['lengkap'] ?? false) class="checkbox checkbox-primary">
                                Lengkap
                            </label>
                            <input type="text" name="checklist[{{ $item }}][keterangan]" 
                                   value="{{ $verifikasi->checklist[$item]['keterangan'] ?? '' }}" 
                                   placeholder="Keterangan" class="input input-bordered flex-1">
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="mt-10 btn btn-success w-full">Simpan Verifikasi</button>
        </form>
    </div>
</div>
@endsection