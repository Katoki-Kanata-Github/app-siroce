<x-guest-layout>
    <div class="flex flex-col items-center justify-center mb-6">
        
        <div class="flex items-center justify-center space-x-2"> 
            <img src="{{ asset('images/download.png') }}" alt="TVRI Logo" class="h-12"> 
            <img src="{{ asset('images/SIROCE.png') }}" alt="SIROCE Logo" class="h-6"> 
        </div>
        <h2 class="text-sm text-gray-700 mt-2">Selamat Datang di Sistem Informasi Ruang Keuangan</h2>
    </div>
    
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="relative mt-4">
            <span class="absolute inset-y-0 start-0 flex items-center ps-3">
                {{-- Ikon User --}}
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </span>
            
            <x-text-input id="email" class="block w-full ps-10 py-3 border-none rounded-lg bg-gray-100 focus:ring-blue-500 focus:border-blue-500" 
                          type="email" name="email" :value="old('email')" required autofocus 
                          autocomplete="username" placeholder="Email/Username Anda" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Input Password --}}
        <div class="relative mt-4">
            <span class="absolute inset-y-0 start-0 flex items-center ps-3">
                {{-- Ikon Kunci --}}
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V9a2 2 0 012-2h0a2 2 0 012 2v2"></path></svg>
            </span>
            
            <x-text-input id="password" class="block w-full ps-10 pe-10 py-3 border-none rounded-lg bg-gray-100 focus:ring-blue-500 focus:border-blue-500"
                          type="password"
                          name="password"
                          required autocomplete="current-password"
                          placeholder="Password Anda" />
                          
            {{-- Tombol untuk toggle password visibility --}}
            <button type="button" id="togglePassword" class="absolute inset-y-0 end-0 flex items-center pe-3 cursor-pointer">
                {{-- Ikon Mata Tertutup --}}
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            </button>
            
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Checkbox Remember Me --}}
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        {{-- Tombol Login --}}
        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="w-full justify-center bg-custom-blue hover:bg-blue-800 rounded-lg py-3 text-lg font-semibold">
                {{ __('Login') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>