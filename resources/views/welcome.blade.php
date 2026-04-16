<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Diskominfo Padang - Smart City Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <style>
        html { scroll-behavior: smooth; }
        
        /* Font Upgrade to Plus Jakarta Sans for a more "Tech/Startup" feel */
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Smooth Animations */
        @keyframes fade-in-up {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        
        /* Custom Scrollbar for horizontal categories */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 
                            400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 
                            800: '#1e40af', 900: '#1e3a8a', 950: '#172554' 
                        },
                        sky: {
                            400: '#38bdf8', 500: '#0ea5e9'
                        }
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                        'tech-pattern': "url(\"data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%233b82f6' fill-opacity='0.05' fill-rule='evenodd'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3Ccircle cx='13' cy='13' r='3'/%3E%3C/g%3E%3C/svg%3E\")",
                    }
                }
            }
        }
    </script>
</head>
<body class="antialiased bg-slate-50 text-slate-800 selection:bg-sky-400 selection:text-white overflow-x-hidden font-sans">

    <nav class="fixed w-full z-50 transition-all duration-300 bg-slate-900/20 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="relative w-11 h-11 flex items-center justify-center">
                        <div class="absolute inset-0 bg-gradient-to-tr from-blue-600 to-sky-400 rounded-xl rotate-3 group-hover:rotate-6 transition-transform duration-300 opacity-80 blur-sm"></div>
                        
                        <div class="relative w-full h-full bg-gradient-to-br from-blue-600 to-sky-500 rounded-xl flex items-center justify-center text-white shadow-xl border border-white/20">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="font-extrabold text-2xl tracking-tight text-white leading-none drop-shadow-md">DISKOMINFO</h1>
                        <div class="flex items-center gap-1.5 mt-1">
                            <span class="h-0.5 w-3 bg-sky-400 rounded-full"></span>
                            <p class="text-[10px] font-bold text-sky-100 uppercase tracking-widest">Padang Smart City</p>
                        </div>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center gap-8">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white/90 hover:text-white transition-colors relative group">
                            Dashboard
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-sky-400 transition-all group-hover:w-full"></span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-white/90 hover:text-white transition-colors">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="group relative px-6 py-2.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white text-sm font-bold transition-all hover:scale-105 active:scale-95 overflow-hidden">
                                <span class="relative z-10">Daftar Akun</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-sky-400/20 to-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

   <main class="relative h-[800px] w-full flex items-center justify-center overflow-hidden bg-slate-900">
    
    <div class="absolute inset-0 z-0">
        {{-- Gambar Utama --}}
        {{-- Catatan: brightness-110 masih dipertahankan agar gambar tetap cerah --}}
        <img src="{{ asset('images/balaikotabaru.png') }}" alt="Balai Kota Padang" class="w-full h-full object-cover object-center scale-105 animate-[pulse_20s_ease-in-out_infinite] brightness-120">
        
        {{-- PERUBAHAN DI SINI: --}}
        {{-- Saya telah menonaktifkan (comment out) kedua overlay di bawah ini untuk menghilangkan efek kabut --}}

        {{-- 1. Overlay Gradien Biru (Penyebab utama efek kabut biru) --}}
        {{-- <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-blue-800/50 to-sky-400/30"></div> --}}
        
        {{-- 2. Overlay Vignette (Penyebab pinggiran gelap) --}}
        {{-- Jika Anda ingin pinggirannya tetap agak gelap, hilangkan tanda komentar pada baris di bawah ini --}}
        {{-- <div class="absolute inset-0 bg-radial-gradient from-transparent via-transparent to-black/30"></div> --}}
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full flex flex-col items-center justify-center h-full text-center">
        
        {{-- ... (Bagian konten teks dan tombol tetap sama) ... --}}
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md shadow-lg mb-8 animate-fade-in-up opacity-0 mx-auto">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
            </span>
            <span class="text-[10px] font-bold text-white uppercase tracking-widest">Diskominfo </span>
        </div>

        <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white tracking-tight mb-6 leading-[1.1] animate-fade-in-up opacity-0 delay-100 drop-shadow-2xl">
            Laporan  <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-white">Digital</span>
            <span class="block mt-1">Diskominfo Kota Padang</span>
        </h1>

        {{-- Catatan: Jika setelah kabut dihilangkan teks ini menjadi sulit dibaca, Anda mungkin perlu menambahkan sedikit 'drop-shadow' pada kelas di bawah ini --}}
        <p class="text-lg md:text-xl text-blue-100/80 mb-10 max-w-2xl mx-auto leading-relaxed font-medium animate-fade-in-up opacity-0 delay-200">
            Akses seluruh layanan publik dan informasi pemerintahan dalam satu genggaman. Cepat, Transparan, dan Terintegrasi.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-5 animate-fade-in-up opacity-0 delay-300 w-full">
            @auth
                <a href="{{ url('/dashboard') }}" class="group relative px-8 py-4 bg-blue-600 rounded-xl text-white font-bold shadow-lg shadow-blue-600/30 hover:bg-blue-500 hover:scale-[1.02] transition-all duration-300 w-full sm:w-auto flex justify-center">
                    <span class="flex items-center gap-2">
                        Akses Dashboard
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </a>
            @else
                <a href="{{ route('login') }}" class="group relative px-8 py-4 bg-blue-600 rounded-xl text-white font-bold shadow-lg shadow-blue-600/30 hover:bg-blue-500 hover:scale-[1.02] transition-all duration-300 w-full sm:w-auto flex justify-center">
                    <span class="flex items-center gap-2">
                        Login Pengguna    
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </span>
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/20 text-white font-bold rounded-xl hover:bg-white/20 transition hover:scale-[1.02] w-full sm:w-auto flex justify-center">
                        Daftar Baru
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce z-20 opacity-70">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
     </div>
    </main>


    <footer class="bg-white border-t border-slate-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-sky-500 rounded-lg flex items-center justify-center text-white shadow-lg">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div>
                             <h4 class="font-bold text-lg text-slate-900 leading-none">DISKOMINFO</h4>
                             <p class="text-xs text-slate-500 mt-1">Kota Padang</p>
                        </div>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Mewujudkan tata kelola pemerintahan yang transparan dan akuntabel melalui teknologi informasi.
                    </p>
                </div>
                
                <div class="md:col-span-2 flex flex-col md:flex-row gap-12 justify-end">
                    <div>
                        <h5 class="font-bold text-slate-900 mb-4">Layanan</h5>
                        <ul class="space-y-3 text-sm text-slate-500 font-medium">
                            <li><a href="#" class="hover:text-blue-600 transition">Pengaduan Masyarakat</a></li>
                            <li><a href="#" class="hover:text-blue-600 transition">Informasi Publik</a></li>
                            <li><a href="#" class="hover:text-blue-600 transition">Data Statistik</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 mb-4">Tautan Penting</h5>
                        <ul class="space-y-3 text-sm text-slate-500 font-medium">
                            <li><a href="https://padang.go.id/" class="hover:text-blue-600 transition" target="_blank" rel="noopener noreferrer">Website Kota Padang</a></li>
                            <li><a href="https://www.komdigi.go.id/" class="hover:text-blue-600 transition" target="_blank" rel="noopener noreferrer">Kementerian Kominfo</a></li>
                            <li><a href="https://www.lapor.go.id/" class="hover:text-blue-600 transition" target="_blank" rel="noopener noreferrer">Lapor!</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-slate-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-400 text-xs font-medium">
                    &copy; 2026 Dinas Komunikasi dan Informatika Kota Padang.
                </p>
                <div class="flex items-center gap-2 px-4 py-2 bg-slate-50 rounded-full border border-slate-100">
                     <span class="text-[10px] font-bold text-slate-400 uppercase">Dev Team</span>
                     <span class="text-[10px] font-bold text-slate-600">PKL SMKN 1 Lintau Buo</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>