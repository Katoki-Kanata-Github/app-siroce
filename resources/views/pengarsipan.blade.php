{{-- resources/views/pengarsipan.blade.php --}}
@extends('layouts.app')
@section('header', 'Input Pengarsipan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 py-6 px-4 ">
    <div class="max-w-7xl mx-auto">

        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h1 class="text-xl font-reguler text-gray-800 mb-3 flex items-center gap-4">
                <i class="fas fa-archive text-2xl text-indigo-600"></i>
                Pilih Filling Cabinet
            </h1>
            <p class="text-sm text-gray-600">Klik Pengarsipan untuk melihat kategori</p>
        

        <!-- 4 KARTU BESAR -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 py-8">

            <!-- 1. UP BENDAHARA (dengan sub kategori KKP, RM, TUP) -->
            <a href="{{ route('categories.show', 'up-bendahara') }}"
               class="group relative block bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-4 transition-all duration-500 overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition"></div>
                <div class="relative p-10 text-center">
                    <i class="fas fa-university text-6xl mb-6 opacity-90"></i>
                    <h3 class="text-xl font-bold mb-3">UP Bendahara</h3>
                </div>
            </a>

            <!-- 2. PNBP -->
            <a href="{{ route('categories.show', 'pnbp') }}"
               class="group relative block bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-4 transition-all duration-500 overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition"></div>
                <div class="relative p-10 text-center">
                    <i class="fas fa-coins text-6xl mb-6 opacity-90"></i>
                    <h3 class="text-xl font-bold">PNBP</h3>
                </div>
            </a>

            <!-- 3. SPM -->
            <a href="{{ route('categories.show', 'spm') }}"
               class="group relative block bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-4 transition-all duration-500 overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition"></div>
                <div class="relative p-10 text-center">
                    <i class="fas fa-file-invoice-dollar text-6xl mb-6 opacity-90"></i>
                    <h3 class="text-xl font-bold">SPM</h3>
                </div>
            </a>

            <!-- 4. LAPORAN KEUANGAN -->
            <a href="{{ route('categories.show', 'laporan-keuangan') }}"
               class="group relative block bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-3xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-4 transition-all duration-500 overflow-hidden">
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition"></div>
                <div class="relative p-10 text-center">
                    <i class="fas fa-chart-pie text-6xl mb-6 opacity-90"></i>
                    <h3 class="text-xl font-bold">Laporan Keuangan</h3>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection