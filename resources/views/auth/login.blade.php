<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Diskominfo Padang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        #carousel-track {
            transition: transform 1.2s cubic-bezier(0.25, 1, 0.5, 1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
    </style>
</head>
<body class="antialiased bg-white h-screen flex overflow-hidden">

    <div class="w-full lg:w-1/2 flex flex-col justify-between p-8 lg:p-12 xl:p-20 bg-white relative z-10">
        
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 bg-brand-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand-200">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <h1 class="font-extrabold text-xl tracking-tight text-slate-900 leading-none">DISKOMINFO</h1>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-0.5">Padang Smart City</p>
            </div>
        </div>

        <div class="w-full max-w-md mx-auto">
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Selamat Datang</h2>
                <p class="text-slate-500">Masuk untuk mengelola data dan layanan kota.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email Dinas</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        </div>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                            class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:bg-white focus:border-brand-500 transition-all text-slate-900 placeholder-slate-400 font-medium" 
                            placeholder="nama@padang.go.id">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-600 font-bold" />
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                        
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-brand-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:bg-white focus:border-brand-500 transition-all text-slate-900 placeholder-slate-400 font-medium" 
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-600 font-bold" />
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-brand-600 border-gray-300 rounded focus:ring-brand-500 cursor-pointer">
                    <label for="remember_me" class="ml-2 block text-sm text-slate-600 cursor-pointer">Ingat saya</label>
                </div>

                <button type="submit" class="w-full py-3.5 px-6 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl shadow-lg shadow-brand-200 transition-all hover:-translate-y-0.5 flex justify-center items-center gap-2">
                    <span>Masuk Sekarang</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-slate-500">Belum punya akun?</p>
                <a href="{{ route('register') }}" class="text-sm font-bold text-brand-600 hover:text-brand-800 hover:underline">Daftar Akun Baru</a>
            </div>
        </div>

        <div class="mt-8 text-center lg:text-left">
            <p class="text-xs text-slate-400 font-medium">&copy; {{ date('Y') }} Diskominfo Kota Padang.</p>
        </div>
    </div>

    <div class="hidden lg:block w-1/2 relative bg-slate-900 overflow-hidden">
        
        <div id="carousel-track" class="absolute inset-0 flex h-full" style="width: 300%; transform: translateX(0%);">
            
            <div class="h-full w-1/3 bg-cover bg-center" style="background-image: url('https://ik.imagekit.io/tvlk/blog/2025/05/Masjid-Raya-Sumatera-Barat.jpg?tr=q-70,c-at_max,w-1000,h-600')"></div>
            
            <div class="h-full w-1/3 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80')"></div>
            
            <div class="h-full w-1/3 bg-cover bg-center" style="background-image: url('https://ik.imagekit.io/tvlk/blog/2025/05/Jembatan-Siti-Nurbaya.jpg?tr=q-70,c-at_max,w-1000,h-600')"></div>
        
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-br from-brand-900/90 to-slate-900/80 mix-blend-multiply z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-transparent z-10"></div>

        <div class="absolute bottom-0 left-0 p-16 w-full z-20 animate-fade-in">
            <div class="mb-6 inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                Smart City System
            </div>
            <h2 class="text-4xl font-extrabold text-white leading-tight mb-4 drop-shadow-md">
                Inovasi Digital untuk<br>Pelayanan Publik Prima.
            </h2>
            <p class="text-slate-300 text-lg leading-relaxed max-w-lg drop-shadow-sm">
                Bergabunglah dalam ekosistem digital Kota Padang yang terintegrasi, transparan, dan akuntabel.
            </p>
            
            <div class="mt-8 flex gap-2">
                <div class="h-1.5 w-12 bg-white rounded-full transition-all duration-500 shadow-sm" id="indicator-1"></div>
                <div class="h-1.5 w-2 bg-white/30 rounded-full transition-all duration-500 shadow-sm" id="indicator-2"></div>
                <div class="h-1.5 w-2 bg-white/30 rounded-full transition-all duration-500 shadow-sm" id="indicator-3"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.getElementById('carousel-track');
            const indicators = [
                document.getElementById('indicator-1'),
                document.getElementById('indicator-2'),
                document.getElementById('indicator-3')
            ];
            let currentSlide = 0;
            const totalSlides = 3;
            const slideInterval = 3000; 

            function updateCarousel() {
                const translateValue = -currentSlide * (100 / totalSlides);
                track.style.transform = `translateX(${translateValue}%)`;

                indicators.forEach((ind, index) => {
                    if (index === currentSlide) {
                        ind.classList.remove('w-2', 'bg-white/30');
                        ind.classList.add('w-12', 'bg-white');
                    } else {
                        ind.classList.remove('w-12', 'bg-white');
                        ind.classList.add('w-2', 'bg-white/30');
                    }
                });
            }

            setInterval(() => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateCarousel();
            }, slideInterval);
        });
    </script>

</body>
</html>