<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        
        <div class="min-h-screen flex bg-white">
            
            <div class="hidden lg:flex lg:w-1/2 bg-blue-700 relative flex-col justify-center items-center text-white p-12 overflow-hidden">
                <div class="absolute inset-0 opacity-20">
                    <img src="https://img.freepik.com/free-photo/smart-city-concept-with-futuristic-architecture_23-2148811933.jpg" class="object-cover w-full h-full" alt="Background">
                </div>
                
                <div class="relative z-10 text-center">
                    <h2 class="text-4xl font-extrabold tracking-tight mb-4">Diskominfo Padang</h2>
                    <p class="text-blue-100 text-lg max-w-md mx-auto">
                        Sistem Informasi Pelayanan & Manajemen Data Terintegrasi Kota Padang.
                    </p>
                </div>
                
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-cyan-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
            </div>

            <div class="w-full lg:w-1/2 flex flex-col justify-center py-12 px-6 sm:px-12 lg:px-24 bg-gray-50">
                <div class="sm:mx-auto sm:w-full sm:max-w-md">
                    {{ $slot }}
                </div>
                
                <div class="mt-8 text-center text-sm text-gray-400">
                    &copy; 2025 Diskominfo Kota Padang. Project PKL.
                </div>
            </div>
            
        </div>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Masuk',
                text: '{{ $errors->first() }}', 
                confirmButtonColor: '#1d4ed8', 
                confirmButtonText: 'Coba Lagi'
            });
        @endif

        @if (session('status'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('status') }}',
                confirmButtonColor: '#1d4ed8',
            });
        @endif
    </script>
</body>
</html>
    