@extends('layouts.app')
@section('header', '' . ($category->name ?? $subCategory->name))

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Header + Filter Tahun -->
    <div class="bg-white rounded-2xl shadow-xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6">
        <div>
            <h1 class="text-xl font-reguler text-gray-800 mb-3 flex items-center gap-4">
                <i class="fas fa-archive text-emerald-600 mr-2"></i>
                Daftar Rak {{ $category->name ?? $subCategory->name }}
            </h1>
            <p class="text-gray-600">
                Menampilkan <strong>{{ $raks->where('year', request('year', $raks->first()->year ?? date('Y')))->count() }}</strong> rak
                @if(request('year') && request('year') != 'all')
                    tahun <strong>{{ request('year') }}</strong>
                @else
                    dari semua tahun
                @endif
            </p>
        </div>

        {{-- <div class = 'fixed top-24 left-80 z-50'> 
            <a href="{{ route('categories.up-bendahara') }}" 
                class= "hover:bg-gray-500 text-gray-700 w-7 h-7 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition transform hover:scale-110">
                <i class = "fas fa-arrow-left text-2xl" ></i>
            </a>
        </div> --}}

        <div class="flex gap-1 items-center">
            <!-- Filter Tahun -->
            <div class="bg-white rounded-2xl shadow-lg p-2 flex items-center">
                <i class="fas fa-calendar-alt text-emerald-600 mx-3"></i>
                <select onchange="window.location.href=this.value" 
                        class="text-lg font-reguler bg-transparent outline-none cursor-pointer pr-8">
                    <option value="{{ request()->fullUrlWithQuery(['year' => 'all']) }}" 
                            {{ request('year') == 'all' || !request('year') ? 'selected' : '' }}>
                        Semua Tahun
                    </option>
                    @foreach($raks->pluck('year')->unique()->sortDesc() as $tahun)
                        <option value="{{ request()->fullUrlWithQuery(['year' => $tahun]) }}"
                                {{ request('year') == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>


<!-- Grid Rak (dengan filter tahun) -->
@php
    $filteredRaks = request('year') && request('year') != 'all' 
        ? $raks->where('year', request('year'))
        : $raks;
@endphp

    <!-- Grid Rak -->
    @if($filteredRaks->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-2">
            @foreach($filteredRaks as $rak)
                <div class="relative group">
                    <a href="{{ route('rak.show', $rak) }}" 
                       class="block bg-gradient-to-br from-indigo-600 to-blue-800 rounded-2xl shadow-lg p-5 text-white text-center hover:from-indigo-700 hover:to-blue-900 transform hover:scale-105 transition duration-300">
                        <i class="fas fa-box-open text-5xl mb-3 opacity-90"></i>
                        <h4 class="text-lg font-medium leading-tight">{{ $rak->name }}</h4>
                        <p class="mt-1 text-sm opacity-90">{{ $rak->year }}</p>
                    </a>

                    <!-- Tombol Edit & Hapus -->
                    @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan')
                            <div class="absolute top-1 right-1 flex gap-2 opacity-0 group-hover:opacity-100 transition duration-300">
                                <button onclick="openRakModal({{ $rak->id }}, '{{ $rak->name }}', {{ $rak->year }})"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button onclick="confirmDeleteRak({{ $rak->id }}, '{{ $rak->name }}')"
                                    class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                        <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        @endif
                    @endauth
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-32">
            <i class="fas fa-box-open text-9xl text-gray-300 mb-8"></i>
            <p class="text-2xl text-gray-500">Belum ada rak</p>
            <p class="text-gray-400 mt-4">Klik tombol hijau untuk menambahkan rak pertama</p>
        </div>
    @endif
</div>

<!-- MODAL TAMBAH / EDIT RAK -->
<dialog id="rakModal" class="modal">
    <div class="modal-box w-4/7 max-w-2xl p-0 overflow-hidden rounded-xl shadow-2xl">
        <div class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white p-3 text-center">
            <h3 class="text-xl font-reguler" id="modalTitle">Tambah Rak Baru</h3>
        </div>
        <form id="rakForm" method="POST" class="p-2 bg-gray-50">
            @csrf
            <input type="hidden" name="category_id" value="{{ $category->id ?? null }}">
            <input type="hidden" name="sub_category_id" value="{{ $subCategory->id ?? null }}">

            <div class="grid grid-cols-1 md:grid-cols-1 gap-1">
                <div>
                    <label class="block text-lg font-reguler text-gray-700 mb-3">Nama Rak</label>
                    <input type="text" name="name" id="rakName" required 
                           class="input input-bordered w-full h-8 text-lg" placeholder="Contoh: Rak-01">
                </div>
                <div>
                    <label class="block text-lg font-reguler text-gray-700 mb-3">Tahun</label>
                    <input type="number" name="year" id="rakYear" value="{{ date('Y') }}" required 
                           class="input input-bordered w-full h-8 text-lg">
                </div>
            </div>

            <div class="flex justify-center gap-6 mt-10">
                <button type="submit" 
                class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white px-8 py-3 rounded-lg font-reguler text-lg shadow hover:shadow-md transition flex items-center gap-2">
                    <i class="fas fa-save mr-2"></i> Simpan Rak
                </button>
                <button type="button" onclick="document.getElementById('rakModal').close()"
                        class="bg-gray-600 text-white px-8 py-3 rounded-xl font-reguler text-lg hover:bg-gray-700 transition">
                    Batal
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- MODAL KONFIRMASI HAPUS -->
<dialog id="deleteModal" class="modal">
    <div class="modal-box text-center p-5">
        <i class="fas fa-exclamation-triangle text-red-600 text-5xl mb-6"></i>
        <h3 class="text-2xl font-reguler mb-4">Yakin hapus rak ini?</h3>
        <p class="text-gray-600 mb-8">Semua folder & dokumen di dalamnya akan <strong>terhapus permanen</strong>.</p>
        <form id="deleteForm" method="POST">
            @csrf @method('DELETE')
            <div class="flex justify-center gap-6">
                <button type="submit" class="bg-red-600 text-white px-5 py-4 rounded-xl font-bold hover:bg-red-700">
                    Ya, Hapus Permanen
                </button>
                <button type="button" onclick="document.getElementById('deleteModal').close()" 
                class="bg-gray-500 text-white px-10 py-4 rounded-xl font-bold hover:bg-gray-600">
                    Batal
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
function openRakModal(id = null, name = '', year = {{ date('Y') }}) {
    const modal = document.getElementById('rakModal');
    const form = document.getElementById('rakForm');
    const title = document.getElementById('modalTitle');

    if (id) {
        title.innerText = 'Edit Rak';
        form.action = `/rak/${id}`;
        form.insertAdjacentHTML('afterbegin', `<input type="hidden" name="_method" value="PUT">`);
    } else {
        title.innerText = 'Tambah Rak Baru';
        form.action = '{{ route('rak.store') }}';
        form.querySelector('input[name="_method"]')?.remove();
    }

    document.getElementById('rakName').value = name;
    document.getElementById('rakYear').value = year;
    modal.showModal();
}

function confirmDeleteRak(id, name) {
    document.getElementById('deleteForm').action = `/rak/${id}`;
    document.querySelector('#deleteModal p').innerHTML = 
        `Yakin hapus rak <strong>${name}</strong>?<br>Semua folder & dokumen akan <strong>terhapus permanen</strong>.`;
    document.getElementById('deleteModal').showModal();
}
</script>
@endsection