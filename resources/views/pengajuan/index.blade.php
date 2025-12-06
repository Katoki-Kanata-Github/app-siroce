@extends('layouts.app')
@section('header', 'Daftar Pengajuan Saya')

@section('content')
<div class="max-w-7xl mx-auto py-10">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Pengajuan Saya</h1>
        <a href="{{ route('pengajuan.create') }}" class="bg-cyan-600 text-white px-6 py-3 rounded-xl">
            + Ajukan Baru
        </a>
    </div>

    <div class="space-y-6">
        @forelse($pengajuans as $pengajuan)
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-xl font-bold">{{ $pengajuan->nama_berkas }}</h3>
                <p class="text-sm text-gray-500 mt-1">Divisi: {{ $pengajuan->divisi }}</p>
                <p class="text-sm text-gray-500">Status: {{ ucfirst($pengajuan->status) }}</p>
                <p class="text-sm text-gray-500">Keterangan: {{ $pengajuan->keterangan ?? '-' }}</p>
                @if($pengajuan->file_pdf)
                    <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank" class="text-cyan-600 hover:underline">
                        Lihat PDF
                    </a>
                @endif
            </div>
        @empty
            <p class="text-center py-10">Belum ada pengajuan</p>
        @endforelse
    </div>
</div>
@endsection