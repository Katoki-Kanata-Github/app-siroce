@extends('layouts.app')

@section('header', 'Profile Saya')

@section('content')
<div class="min-h-screen bg-gray-50 py-1 px-6">
    <div class="max-w-2xl mx-auto">
        <!-- Kartu Profile -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header Hijau -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-5 text-center">
                <div class="w-32 h-32 mx-auto bg-white/20 rounded-full flex items-center justify-center text-6xl font-bold backdrop-blur-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <h1 class="text-3xl font-bold mt-6">{{ auth()->user()->name }}</h1>
                <p class="text-lg opacity-90">{{ auth()->user()->email }}</p>
                <span class="inline-block mt-4 px-6 py-2 rounded-full text-lg font-reguler uppercase
                    @if(auth()->user()->role == 'admin') bg-red-500
                    @elseif(auth()->user()->role == 'keuangan') bg-amber-500
                    @else bg-gray-500 @endif text-white">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <div class="p-10 space-y-10">
                <!-- Update Profile -->
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                                   class="input input-bordered w-full h-12">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                                   class="input input-bordered w-full h-12">
                        </div>
                    </div>
                </form>

                <hr class="border-gray-300">

                <!-- Ganti Password -->
                <form action="{{ route('profile.password') }}" method="POST" class="space-y-6">
                    @csrf @method('PATCH')
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Ganti Password</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <input type="password" name="current_password" placeholder="Password Lama" required class="input input-bordered">
                        <input type="password" name="password" placeholder="Password Baru" required class="input input-bordered">
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required class="input input-bordered">
                    </div>
                    <button type="submit" class="btn btn-warning text-white px-10">
                        Ganti Password
                    </button>
                    <button type="submit" class="btn btn-success px-10 py-3 bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-lg font-reguler text-lg shadow hover:shadow-md transition flex items-center gap-2">
                        Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection