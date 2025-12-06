{{-- @extends('layouts.app')
@section('header', 'UP Bendahara')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-2xl font-reguler text-gray-800 mb-7 text-center">
        Pilih Jenis UP Bendahara
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        @foreach($subCategories as $sub)
            <a href="{{ route('subcategories.show', $sub) }}"
               class="block bg-gradient-to-br from-teal-600 to-cyan-700 rounded-2xl shadow-2xl p-16 text-white text-center hover:from-teal-700 hover:to-cyan-800 transform hover:scale-105 transition duration-300">
                <h3 class="text-2xl font-extrabold uppercase">{{ $sub->name }}
                    <i class="fas fa-archive text-emerald-600 mr-4"></i>
                </h3>
            </a>
        @endforeach
    </div>
</div>
@endsection --}}

@extends('layouts.app')
@section('header', 'Up Bendahara')

@section('content')
<div class="space-y-2">
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h1 class="text-xl font-reguler text-gray-800 mb-3 flex items-center gap-4">
            <i class="fas fa-archive text-2xl text-indigo-600"></i>
            Pilih Kategori Arsip
        </h1>
        <p class="text-sm text-gray-600">Klik kategori untuk melihat sub-kategori / rak arsip</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 bg-white rounded-2xl shadow-xl p-4">
        
        <a href="{{ route('subcategories.show', 'KKP') }}" 
           class="group bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 overflow-hidden">
            <div class="p-10 text-center">
                <div class="w-24 h-24 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-file-invoice-dollar text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold">KKP</h3>
                <p class="text-purple-100 mt-2">Kuitansi Keuangan & Pertanggungjawaban</p>
            </div>
        </a>

        <a href="{{ route('subcategories.show', 'RM') }}" 
           class="group bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 overflow-hidden">
            <div class="p-10 text-center">
                <div class="w-24 h-24 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-receipt text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold">RM</h3>
                <p class="text-teal-100 mt-2">Rincian Maklon / Realisasi</p>
            </div>
        </a>

        <a href="{{ route('subcategories.show', 'TUP') }}" 
           class="group bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 overflow-hidden">
            <div class="p-10 text-center">
                <div class="w-24 h-24 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-hand-holding-usd text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold">TUP</h3>
                <p class="text-emerald-100 mt-2">Tambahan Uang Persediaan</p>
            </div>
        </a>

        {{-- Button Tambah --}}
        <dialog id="subCategoryModal" class="modal">
            <div class="modal-box w-4/7 max-w-2xl p-0 overflow-hidden rounded-xl shadow-2xl">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white p-3 text-center">
                    <h3 class="text-xl font-reguler" id="ModalTitle">Tambah Sub Categories Baru</h3>
                </div>
                <form id="subcategoryForm" method="POST" class="p-3 bg-gray-50">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category->id ?? null }}">
                    <input type="hidden" name="sub_category_id" value="{{ $subCategory->id ?? null }}">
        
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-1">
                        <label class="block text-lg font-reguler text-gray-700 mb-3">Nama Sub-Categories</label>
                        <input type="text" name="name" id="folderName" required 
                               class="input input-bordered w-full max-w-lg h-8 text-lg" 
                               placeholder="Contoh: LS">
                    </div>
        
                    <div class="flex justify-center gap-6 mt-10">
                        <button type="submit" 
                                class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white px-8 py-3 rounded-lg font-reguler text-lg shadow hover:shadow-md transition flex items-center gap-2">
                            <i class="fas fa-save text-sm mr-2"></i> Simpan Sub
                        </button>
                        <button type="button" onclick="document.getElementById('subcategoryModal').close()"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-reguler text-lg shadow-lg hover:shadow-xl transition duration-200">
                        Batal
                        </button>
                    </div>
                </form>
            </div>
        </dialog>
    </div>
</div>
@endsection