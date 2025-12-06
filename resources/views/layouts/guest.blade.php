<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    
    {{-- Favicon (Pastikan file favicon.ico ada di folder public/) --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}"> 

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    {{--
        Tampilan Background Full Screen dengan Efek Blur
        Asumsi: file background.jpg ada di folder public/images/
    --}}
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 relative">
        <div 
            class="absolute inset-0 bg-cover bg-center" 
            style="background-image: url('{{ asset('images/Tvri.jpg') }}'); filter: blur(2px);">
        </div>

        {{-- Container Form (Foreground) --}}
        <div class="relative z-10 w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-lg">
            
            {{ $slot }}

        </div>
    </div>
    
    {{-- Skrip JavaScript untuk Toggle Password Visibility --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            
            // Verifikasi elemen ada sebelum menambahkan listener
            if (passwordInput && toggleButton) {
                const eyeOpen = document.getElementById('eyeOpen');
                const eyeClosed = document.getElementById('eyeClosed');

                toggleButton.addEventListener('click', function() {
                    // 1. Ganti tipe input (password <-> text)
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    // 2. Ganti ikon
                    if (type === 'password') {
                        // Jika kembali ke 'password' (tertutup), tampilkan mata terbuka (eyeOpen)
                        eyeOpen.classList.remove('hidden');
                        eyeClosed.classList.add('hidden');
                    } else {
                        // Jika menjadi 'text' (terbuka), tampilkan mata tertutup (eyeClosed)
                        eyeOpen.classList.add('hidden');
                        eyeClosed.classList.remove('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>