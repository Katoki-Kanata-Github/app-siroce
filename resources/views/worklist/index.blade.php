@extends('layouts.app')
@section('header', 'Work List Verifikasi')

@section('content')
<div class="max-w-7xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8">Daftar Pengajuan Masuk</h1>

    <div class="space-y-6">
        @forelse($pengajuans as $pengajuan)
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-xl font-bold">{{ $pengajuan->nama_berkas }}</h3>
                <p class="text-sm text-gray-500 mt-1">Dari: {{ $pengajuan->user->name }} ({{ $pengajuan->divisi }})</p>
                <p class="text-sm text-gray-500">Status: {{ ucfirst($pengajuan->status) }}</p>
                <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank" class="text-cyan-600 hover:underline">
                    Lihat PDF
                </a>
                <a href="{{ route('worklist.verifikasi', $pengajuan) }}" class="ml-4 bg-amber-600 text-white px-4 py-2 rounded-xl">
                    Verifikasi
                </a>
            </div>
        @empty
            <p class="text-center py-10">Belum ada pengajuan</p>
        @endforelse
    </div>
</div>
@endsection