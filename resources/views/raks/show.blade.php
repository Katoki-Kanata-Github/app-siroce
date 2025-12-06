@extends('layouts.app')
@section('header', '' . $rak->name . ' - ' . $rak->year)

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Header + Tombol Tambah Folder -->
    <div class="flex justify-between items-center mb-12 bg-white rounded-2xl shadow-xl p-6">
        <div>
            <h1 class="text-xl font-reguler text-gray-800 flex items-center">
                <i class="fas fa-folder-open text-indigo-600 mr-4"></i>
                Folder : {{ $rak->name }}
            </h1>
            <p class="text-sm text-gray-600 mt-1">Tahun {{ $rak->year }} • {{ $folders->count() }} folder tersedia</p>
        </div>
    </div>

    <!-- Grid Folder -->
    @if($folders->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($folders as $folder)
                <div class="relative group">
                    <!-- Kartu Folder -->
                    <a href="{{ route('folder.show', $folder) }}" 
                       class="block bg-gradient-to-br from-indigo-600 to-blue-700 rounded-3xl shadow-2xl p-5 text-white text-center hover:from-indigo-700 hover:to-blue-800 transform hover:scale-105 transition duration-300">
                        <i class="fas fa-folder-open text-5xl mb-4 opacity-90"></i>
                        <p class="text-xl font-reguler mt-4">{{ $folder->name }}</p>
                    </a>

                    <!-- Tombol Edit & Hapus (pojok kanan atas) -->
                    @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan')
                            <div class="absolute top-1 right-1 flex gap-2 opacity-0 group-hover:opacity-100 transition duration-300 z-10">
                                <button onclick="openFolderModal({{ $folder->id }}, '{{ $folder->name }}')"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="confirmDeleteFolder({{ $folder->id }}, '{{ $folder->name }}')"
                                        class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        @endif
                    @endauth
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-32 bg-white rounded-3xl shadow-xl">
            <i class="fas fa-folder-open text-7xl text-gray-200 mb-8"></i>
            <p class="text-2xl text-gray-500 font-reguler">Belum ada folder</p>
            <p class="text-gray-400 mt-4 text-lg">Klik tombol biru untuk menambahkan folder pertama</p>
        </div>
    @endif
</div>

<!-- MODAL TAMBAH / EDIT FOLDER -->
<dialog id="folderModal" class="modal">
    <div class="modal-box w-4/7 max-w-2xl p-0 overflow-hidden rounded-xl shadow-2xl">
        <div class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white p-3 text-center">
            <h3 class="text-xl font-reguler" id="folderModalTitle">Tambah Folder Baru</h3>
        </div>
        <form id="folderForm" method="POST" class="p-3 bg-gray-50">
            @csrf
            <input type="hidden" name="rak_id" value="{{ $rak->id }}">

            <div class="grid grid-cols-1 md:grid-cols-1 gap-1">
                <label class="block text-lg font-reguler text-gray-700 mb-3">Nama Folder</label>
                <input type="text" name="name" id="folderName" required 
                       class="input input-bordered w-full max-w-lg h-8 text-lg" 
                       placeholder="Contoh: Folder 01 - SPM Januari">
            </div>

            <div class="flex justify-center gap-6 mt-10">
                <button type="submit" 
                        class="bg-gradient-to-r from-indigo-600 to-blue-700 text-white px-8 py-3 rounded-lg font-reguler text-lg shadow hover:shadow-md transition flex items-center gap-2">
                    <i class="fas fa-save text-sm mr-2"></i> Simpan Folder
                </button>
                <button type="button" onclick="document.getElementById('folderModal').close()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-xl font-reguler text-lg shadow-lg hover:shadow-xl transition duration-200">
                Batal
                </button>
            </div>
        </form>
    </div>
</dialog>

<!-- MODAL KONFIRMASI HAPUS FOLDER -->
<dialog id="deleteFolderModal" class="modal">
    <div class="modal-box text-center p-4">
        <i class="fas fa-exclamation-triangle text-red-600 text-5xl mb-6"></i>
        <h3 class="text-2xl font-reguler mb-4">Yakin hapus Folder Ini?</h3>
        <p class="text-gray-600 mb-8">
             <strong id="folderToDelete"></strong> dan <strong>semua dokumen di dalamnya</strong> akan terhapus permanen.
        </p>
        <form id="deleteFolderForm" method="POST">
            @csrf @method('DELETE')
            <div class="flex justify-center gap-6">
                <button type="submit" class="bg-red-600 text-white text-1xl px-5 py-4 rounded-xl font-bold hover:bg-red-700">
                    Ya, Hapus Permanen
                </button>
                <button type="button" onclick="document.getElementById('deleteFolderModal').close()" 
                        class="bg-gray-500 text-white text-1xl px-10 py-4 rounded-xl font-bold hover:bg-gray-600">
                    Batal
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
function openFolderModal(id = null, name = '') {
    const modal = document.getElementById('folderModal');
    const form = document.getElementById('folderForm');
    const title = document.getElementById('folderModalTitle');

    if (id) {
        title.innerText = 'Edit Nama Folder';
        form.action = `/folder/${id}`;
        form.insertAdjacentHTML('afterbegin', `<input type="hidden" name="_method" value="PUT">`);
    } else {
        title.innerText = 'Tambah Folder Baru';
        form.action = '{{ route('folder.store') }}';
        form.querySelector('input[name="_method"]')?.remove();
    }

    document.getElementById('folderName').value = name;
    modal.showModal();
}

function confirmDeleteFolder(id, name) {
    document.getElementById('folderToDelete').innerText = name;
    document.getElementById('deleteFolderForm').action = `/folder/${id}`;
    document.getElementById('deleteFolderModal').showModal();
}

</script>
@endsection