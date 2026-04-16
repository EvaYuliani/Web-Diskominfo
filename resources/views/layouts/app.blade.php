<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
        <style>
            html { scroll-behavior: smooth; }
            [x-cloak] { display: none !important; }
            
            /* Custom Scrollbar agar dashboard terlihat rapi */
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
            ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-slate-800" x-data="{ sidebarOpen: false }">
        
        <div class="flex h-screen overflow-hidden">

            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transition-transform duration-300 md:relative md:translate-x-0 flex flex-col shadow-lg md:shadow-none">
                
                @include('layouts.navigation')
            </aside>

            <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
                
                <div class="md:hidden flex items-center justify-between bg-white border-b border-slate-200 p-4 sticky top-0 z-30">
                    <div class="font-extrabold text-lg text-indigo-600 tracking-tight">DISKOMINFO</div>
                    <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 focus:outline-none hover:text-indigo-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto bg-[#F8FAFC]">
                    
                    @if (isset($header))
                        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-20 shadow-sm">
                            <div class="max-w-7xl mx-auto py-5 px-6 sm:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif

                    <main class="p-6 sm:p-8">
                        {{ $slot }}
                    </main>

                    <div class="p-6 text-center text-xs text-slate-400 font-medium">
                        &copy; {{ date('Y') }} Diskominfo Padang Management App
                    </div>
                </div>
            </div>

            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak 
                 class="fixed inset-0 z-40 bg-slate-900/20 backdrop-blur-sm md:hidden transition-opacity"></div>

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    background: '#fff',
                    color: '#1e293b',
                    iconColor: '#3b82f6',
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: { popup: 'rounded-xl shadow-lg border border-slate-100' }
                });

                @if(session('success'))
                    Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
                @endif
                @if(session('error'))
                    Toast.fire({ icon: 'error', title: "{{ session('error') }}", iconColor: '#ef4444' });
                @endif
                @if($errors->any())
                    Toast.fire({ icon: 'warning', title: 'Periksa inputan Anda', iconColor: '#f59e0b' });
                @endif
            });
        </script>
    </body>
</html>