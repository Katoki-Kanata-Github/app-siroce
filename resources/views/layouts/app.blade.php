<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIROCE - Sistem Arsip Digital TVRI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('storage/images/logo-tvri.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, input, button, select, textarea {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        h1, h2, h3, h4, .font-bold, .btn, .card {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
@auth

<header class="fixed top-0 left-64 right-0 h-20 bg-white/80 backdrop-blur-xl shadow-xl border-b border-gray-200/50 z-50">
    <div class="h-full px-6 lg:px-10 flex items-center justify-between">

        <!-- KIRI: LOGO TVRI + JUDUL HALAMAN -->
        <div class="flex items-center gap-6">
            <!-- Logo TVRI kecil -->
            <div class="flex-shrink-0">
                <img src="{{ asset('images/tvri.png') }}" 
                     alt="TVRI" 
                     class="h-10 w-auto object-contain drop-shadow-md">
                <img src="{{ asset('images/SIROCE.png') }}" 
                    alt="SIROCE" class="h-5 w-auto">     
            </div>

            <!-- Garis pemisah halus -->
            <div class="h-12 w-px bg-gradient-to-b from-transparent via-gray-300 to-transparent"></div>

            <!-- Judul halaman -->
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-600 to-cyan-800 bg-clip-text text-transparent">
                    @yield('header', 'SIROCE TVRI')
                </h1>
                <p class="text-sm text-gray-500 mt-1">Sistem Informasi Arsip Digital</p>
            </div>
        </div>
        
        <!-- KANAN: SEARCH ICON + PROFILE -->
        <div class="flex items-center gap-6">

            <!-- IKON SEARCH — KLIK UNTUK BUKA SEARCH BAR -->
            <button id="search-trigger" 
                    class="relative p-4 rounded-full hover:bg-white/60 transition-all duration-300 group">
                <i class="fas fa-search text-xl text-gray-700 group-hover:text-cyan-600 transition"></i>
                <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
            </button>

            <!-- PROFILE DROPDOWN (yang sudah kamu punya) -->
            <div class="relative group">
                <!-- profile button kamu -->
                <button class="flex items-center gap-4 hover:bg-white/60 rounded-2xl p-3 transition-all duration-300">
                    <div class="relative">
                        <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-emerald-500 rounded-full blur opacity-75 group-hover:opacity-100 transition"></div>
                        <div class="relative w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    </div>
                    <div class="hidden lg:block text-left">
                        <p class="font-bold text-gray-800">{{ auth()->user()->name }}</p>
                        <span class="text-xs text-gray-600 capitalize">{{ auth()->user()->role }}</span>
                    </div>
                    <i class="fas fa-chevron-down text-gray-600 text-sm transition group-hover:rotate-180"></i>
                </button>

            <!-- DROPDOWN -->
            <div class="absolute right-0 top-full mt-4 w-80 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-gray-200/50 overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-500 transform group-hover:translate-y-2">
                
                <!-- Header dropdown -->
                <div class="bg-gradient-to-r from-cyan-500 to-emerald-500 p-5 text-white">
                    <p class="text-xl font-bold">{{ auth()->user()->name }}</p>
                    <p class="text-sm opacity-90">{{ auth()->user()->email }}</p>
                    <div class="mt-3">
                        <span class="inline-block px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider
                            @if(auth()->user()->role == 'admin') bg-red-600
                            @elseif(auth()->user()->role == 'staff') bg-amber-600
                            @else bg-green-600 @endif">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>

                <!-- Menu dropdown -->
                <div class="p-2 space-y-2">
                    <a href="{{ route('profile.show') }}" 
                       class="flex items-center gap-4 px-5 py-2 rounded-2xl hover:bg-gray-50 transition">
                        <i class="fas fa-user-circle text-xl text-cyan-600"></i>
                        <div>
                            <p class="font-semibold">Profile & Password</p>
                            <p class="text-xs text-gray-500">Kelola akun Anda</p>
                        </div>
                    </a>

                    <hr class="border-gray-200">

                    <a href="#" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-red-50 text-red-600 transition">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                        <div>
                            <p class="font-semibold">Logout</p>
                            <p class="text-xs">Keluar dari aplikasi</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>
</header>

<!-- SEARCH OVERLAY FULLSCREEN (awalnya hidden) -->
<div id="search-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-xl z-[60] hidden flex items-start justify-center pt-32">
    <div class="w-full max-w-4xl px-6">
        <!-- Tombol close -->
        <button id="search-close" class="absolute top-10 right-10 text-white/80 hover:text-white text-4xl transition">
            <i class="fas fa-times"></i>
        </button>

        <!-- Search bar besar -->
        <form action="{{ route('search') }}" method="GET" class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-xl text-cyan-400"></i>
            <input type="text" 
                   name="q" 
                   placeholder="Cari dokumen, uraian, SPM, UP Bendahara, no item, kode klasifikasi..." 
                   autocomplete="off"
                   class="w-full px-10 py-2 text-lg font-medium text-white bg-white/10 backdrop-blur-2xl border border-white/20 rounded-3xl focus:outline-none focus:ring-4 focus:ring-cyan-500/50 placeholder-white/50 transition-all duration-500 shadow-2xl"
                   autofocus>
            <button type="submit" class="absolute right-6 top-1/2 -translate-y-1/2 bg-gradient-to-r from-cyan-500 to-emerald-500 hover:from-cyan-600 hover:to-emerald-600 px-7 py-2 rounded-xl font-bold text-white shadow-xl transition">
                Cari
            </button>
        </form>

        <!-- Hot keywords (bonus!) -->
        <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach(['SPM 2025', 'UP Bendahara KKP', 'Laporan Keuangan 2024', 'PNBP Bulan Ini'] as $keyword)
                <a href="{{ route('search') }}?q={{ urlencode($keyword) }}" 
                   class="block text-center py-4 px-6 bg-white/10 backdrop-blur-xl rounded-2xl text-white/80 hover:bg-white/20 hover:text-white transition text-sm font-medium">
                    {{ $keyword }}
                </a>
            @endforeach
        </div>
    </div>
</div>
        
    </div>
</header>

<aside class="fixed left-0 top-0 bottom-0 w-64 bg-gradient-to-b from-cyan-700 to-cyan-900 text-white z-40 overflow-y-auto">
    <!-- USER CARD DI ATAS (gantinya logo) -->
    <div class="p-6 border-b border-white/10 bg-white/5 backdrop-blur-xl">
        <div class="flex items-center gap-5">
            <!-- Avatar besar dengan ring glow -->
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-emerald-500 rounded-full blur opacity-70"></div>
                <div class="relative w-16 h-16 bg-gradient-to-br from-cyan-600 to-emerald-600 rounded-full flex items-center justify-center text-2xl font-bold shadow-2xl">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>

            <!-- Info user -->
            <div class="flex-1">
                <p class="font-bold text-lg truncate">{{ auth()->user()->name }}</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-xs px-3 py-1 rounded-full font-reguler uppercase tracking-wider
                        @if(auth()->user()->role == 'admin') bg-red-500/20 text-red-300
                        @elseif(auth()->user()->role == 'staff') bg-amber-500/20 text-amber-300
                        @else bg-emerald-500/20 text-emerald-300 @endif">
                        {{ auth()->user()->role }}
                    </span>
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU UTAMA -->
    <nav class="p-4 space-y-1">

        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300 group
           {{ request()->routeIs('dashboard') ? 'bg-cyan-600 shadow-xl shadow-cyan-600/30 font-bold' : 'hover:bg-white/10' }}">
            <i class="fas fa-home text-xl group-hover:scale-110 transition"></i>
            <span>Dashboard</span>
            @if(request()->routeIs('dashboard'))
                <i class="ml-auto fas fa-circle text-xs text-cyan-300 animate-pulse"></i>
            @endif
        </a>
        

        <a href="{{ route('pengarsipan') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300 group font-bold
           {{ request()->is('pengarsipan') ? 'bg-cyan-600 shadow-xl shadow-cyan-600/30 font-bold' : 'hover:bg-white/10' }}">
            <i class="fas fa-folder-plus text-xl group-hover:scale-110 transition"></i>
            <span>Input Pengarsipan</span>
        </a>

        @if(in_array(auth()->user()->role, ['program', 'berita', 'teknik', 'kmb', 'promo', 'umum', 'tata_usaha', 'pengembangan_usaha']))
            <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-4 py-4 px-5 rounded-xl hover:bg-cyan-800 transition 
            {{ request()->is('pengajuan') ? 'bg-cyan-600 shadow-xl shadow-cyan-600/30 font-bold' : 'hover:bg-white/10' }}">
                <i class="fas fa-paper-plane text-xl group-hover:scale-110 transition"></i>
                <span>Pengajuan Saya</span>
            </a>
        @endif

        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'keuangan')
            <a href="{{ route('worklist.index') }}" class="flex items-center gap-4 py-4 px-5 rounded-xl hover:bg-cyan-800 transition 
            {{ request()->is('worklist.*') ? 'bg-cyan-600 shadow-xl shadow-cyan-600/30 font-bold' : 'hover:bg-white/10' }}">
                <i class="fas fa-list-check text-xl group-hover:scale-110 transition"></i>
                <span>Worklist Verifikasi</span>
            </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <a href="#" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition-all duration-300 group">
            <i class="fas fa-users-cog text-xl group-hover:scale-110 transition"></i>
            <span>Manajemen User</span>
        </a>
        @endif
    </nav>

    <!-- STATISTIK MINI DI BAWAH (bonus keren!) -->
    <div class="absolute bottom-0 left-0 right-0 p-2 border-t border-white/10 bg-black/30 backdrop-blur-md">
        <div class="grid grid-cols-2 gap-4 text-center text-xs">
            <div>
                <p class="text-gray-400">Total Dokumen</p>
                <p class="text-2xl font-bold text-cyan-400">{{ number_format($stats['total_dokumen'] ?? 0) }}</p>
            </div>
            <div>
                <p class="text-gray-400">Bulan Ini</p>
                <p class="text-2xl font-bold text-emerald-400">{{ $stats['dokumen_bulan_ini'] ?? 0 }}</p>
            </div>
        </div>
        <p class="text-center text-gray-500 text-xs mt-4">SIROCE TVRI © 2025</p>
    </div>
</aside>

<!-- KONTEN UTAMA -->
<main class="pl-64 pt-20 min-h-screen">
    <div class="p-6 lg:p-10">
        @yield('content')
    </div>
</main>

<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>


<!-- Button Kembali -->
@php
    $noBackButtonRoutes = ['dashboard', 'pengarsipan']; // tambah route lain kalau perlu
    $currentRoute = request()->route()->getName();
@endphp

@if(!in_array($currentRoute, $noBackButtonRoutes) && !request()->routeIs('categories.index'))
    <div class="fixed top-24 left-80 z-50">
        <a href="javascript:history.back()" 
            class=" hover:bg-gray-500 text-gray-700 w- h-5 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition transform hover:scale-110">
            <i class="fas fa-arrow-left text-2xl"></i>
        </a>
    </div>
@endif

        <main class="flex-1 p-5 overflow-y-auto">
            @if(session('success'))
            <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-20 animate-pulse">
                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 max-w-sm">
                    <i class="fas fa-check-circle text-1xl"></i>
                    <span class="font-reguler text-lg">{{ session('success') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 animate-pulse">
                <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 max-w-sm">
                    <i class="fas fa-exclamation-triangle text-1xl"></i>
                    <span class="font-reguler text-lg">{{ session('error') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif
        </main>
    </div>
</div>

{{-- ==================== FLOATING ACTION BUTTON (FAB) - HANYA ADMIN ==================== --}}
@if(auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
<div class="fixed bottom-8 right-8 z-50 group">
    <!-- Tombol Utama FAB -->
    <button id="fabMain"
            class="bg-gradient-to-r from-indigo-600 to-blue-800 text-white w-12 h-12 rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all duration-300 flex items-center justify-center">
        <i class="fas fa-plus text-3xl transition-transform duration-500 group-hover:rotate-90"></i>
    </button>

    <!-- Menu FAB -->
    <div id="fabMenu" class="absolute bottom-20 right-0 flex flex-col items-end space-y-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-500 ease-out">
        
        <!-- Tambah Rak (di halaman kategori / subkategori) -->
        
        {{-- @if(in_array(Route::currentRouteName(), ['categories.show']))
            <button onclick="openSubCategoryModal()"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 transform translate-x-16 group-hover:translate-x-0 transition-all duration-300 delay-75">
                <i class="fas fa-box text-lg"></i>
                <span class="font-reguler">Tambah</span>
            </button>
        @endif --}}

        @if(in_array(Route::currentRouteName(), ['subcategories.show']))
            <button onclick="openRakModal()" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 transform translate-x-16 group-hover:translate-x-0 transition-all duration-300 delay-75">
                <i class="fas fa-box text-lg"></i>
                <span class="font-reguler">Tambah</span>
            </button>
        @endif

        <!-- Tambah Folder (di halaman rak) -->
        @if(Route::currentRouteName() == 'rak.show')
            <button onclick="openFolderModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 transform translate-x-16 group-hover:translate-x-0 transition-all duration-300 delay-100">
                <i class="fas fa-folder-plus text-xl"></i>
                <span class="font-reguler">Tambah</span>
            </button>
        @endif

        <!-- Upload Dokumen (di halaman folder) -->
        @if(Route::currentRouteName() == 'folder.show' && isset($folder))
            <a href="{{ route('document.create', $folder) }}" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 transform translate-x-16 group-hover:translate-x-0 transition-all duration-300 delay-150">
                <i class="fas fa-cloud-upload-alt text-xl"></i>
                <span class="font-bold">Upload Dokumen</span>
            </a>
        @endif
    </div>
</div>
@endif

{{-- Klik di luar FAB = tutup menu --}}
<script>
    document.addEventListener('click', function(e) {
        const fab = document.querySelector('.group');
        if (fab && !fab.contains(e.target)) {
            const menu = document.getElementById('fabMenu');
            if (menu) {
                menu.classList.add('opacity-0', 'invisible');
                setTimeout(() => menu.classList.remove('opacity-0', 'invisible'), 300);
            }
        }
    });
</script>
@else

    <div class="min-h-screen">
    </div>
@endauth

</body>
<!-- SCRIPT UNTUK BUKA/TUTUP SEARCH -->
<script>
    document.getElementById('search-trigger').addEventListener('click', () => {
        document.getElementById('search-overlay').classList.remove('hidden');
        document.querySelector('#search-overlay input').focus();
    });
    
    document.getElementById('search-close').addEventListener('click', () => {
        document.getElementById('search-overlay').classList.add('hidden');
    });
    
    // Tutup dengan ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.getElementById('search-overlay').classList.add('hidden');
        }
    });
    </script>
</html>