<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            
            @if(Auth::user()->role === 'admin')
            
            <div class="space-y-8">

                <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-700 p-6 sm:p-8 relative overflow-hidden text-white">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-600 rounded-full blur-[80px] opacity-20 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-600 rounded-full blur-[80px] opacity-20 pointer-events-none"></div>
                    
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6 relative z-10">
                        <div class="h-20 w-20 flex-shrink-0 bg-white/10 rounded-2xl border border-white/10 flex items-center justify-center text-3xl font-bold backdrop-blur-sm shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        
                        <div class="flex-1 text-center md:text-left">
                            <h1 class="text-3xl font-extrabold mb-2">{{ Auth::user()->name }}</h1>
                            <div class="flex flex-wrap justify-center md:justify-start gap-3 text-sm font-medium text-slate-300">
                                <span class="flex items-center gap-1.5 px-3 py-1 bg-white/10 rounded-full border border-white/5">
                                     <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                     {{ Auth::user()->email }}
                                </span>
                                <span class="flex items-center gap-1.5 px-3 py-1 bg-indigo-500/20 text-indigo-300 rounded-full border border-indigo-500/30 uppercase tracking-wider text-xs font-bold">
                                    Super Administrator
                                </span>
                            </div>
                        </div>

                        <div class="hidden md:block text-right">
                            <p class="text-xs text-slate-400 uppercase font-bold tracking-widest mb-1">Tanggal Sistem</p>
                            <p class="text-2xl font-mono font-bold">{{ date('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    
                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between h-32 hover:border-indigo-300 transition-colors group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Petugas</p>
                                <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                            </div>
                            <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-full rounded-full" style="width: 100%"></div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between h-32 hover:border-green-300 transition-colors group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Akun Aktif</p>
                                <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ \App\Models\User::where('role', 'user')->where('is_active', 1)->count() }}</h3>
                            </div>
                            <div class="p-2 bg-green-50 text-green-600 rounded-lg group-hover:bg-green-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        @php
                            $totalUser = \App\Models\User::where('role', 'user')->count();
                            $activeUser = \App\Models\User::where('role', 'user')->where('is_active', 1)->count();
                            $percentActive = $totalUser > 0 ? ($activeUser / $totalUser) * 100 : 0;
                        @endphp
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-green-500 h-full rounded-full" style="width: {{ $percentActive }}%"></div>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between h-32 hover:border-amber-300 transition-colors group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Perlu Verifikasi</p>
                                <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ \App\Models\User::where('role', 'user')->where('is_active', 0)->count() }}</h3>
                            </div>
                            <div class="p-2 bg-amber-50 text-amber-600 rounded-lg group-hover:bg-amber-500 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-500">
                            User menunggu persetujuan login.
                        </p>
                    </div>

                    <a href="{{ route('admin.users') }}" class="bg-indigo-600 p-5 rounded-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all cursor-pointer flex flex-col justify-center items-center text-center group h-32">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white mb-2 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                        </div>
                        <span class="text-white font-bold text-sm">Manajemen Database</span>
                        <span class="text-indigo-200 text-[10px] mt-1">Buka Tabel Lengkap</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <div>
                                <h3 class="font-bold text-gray-800">Pendaftaran Terbaru</h3>
                                <p class="text-xs text-gray-500 mt-1">5 user terakhir yang mendaftar ke sistem.</p>
                            </div>
                            <a href="{{ route('admin.users') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Lihat Semua &rarr;</a>
                        </div>
                        <div class="overflow-x-auto flex-1">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-white text-gray-400 font-bold border-b border-gray-100 text-xs uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4">User</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-right">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach(\App\Models\User::where('role', 'user')->latest()->take(5)->get() as $user)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-900">{{ $user->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($user->is_active)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-green-50 text-green-700 text-[10px] font-bold border border-green-100">
                                                    AKTIF
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-100">
                                                    PENDING
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right text-xs text-gray-500 font-mono">
                                            {{ $user->created_at->format('d/m/Y') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if(\App\Models\User::where('role', 'user')->count() == 0)
                                        <tr><td colspan="3" class="px-6 py-10 text-center text-gray-400 text-sm italic">Belum ada data user.</td></tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h4 class="font-bold text-gray-800 text-sm mb-6">Komposisi Pengguna</h4>
                        
                        @php
                            $totalAll = \App\Models\User::count();
                            $countAdmin = \App\Models\User::where('role', 'admin')->count();
                            $countUser = \App\Models\User::where('role', 'user')->count();
                            $percentAdmin = $totalAll > 0 ? ($countAdmin / $totalAll) * 100 : 0;
                            $percentUser = $totalAll > 0 ? ($countUser / $totalAll) * 100 : 0;
                        @endphp

                        <div class="mb-5">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-600">Administrator</span>
                                <span class="font-bold text-slate-800">{{ $countAdmin }} Akun</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-slate-800 h-2 rounded-full" style="width: {{ $percentAdmin }}%"></div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-indigo-600">Petugas (User)</span>
                                <span class="font-bold text-indigo-800">{{ $countUser }} Akun</span>
                            </div>
                            <div class="w-full bg-indigo-50 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: {{ $percentUser }}%"></div>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-gray-100">
                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Menu Admin</h5>
                            <div class="space-y-2">
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg bg-gray-50 hover:bg-gray-100 text-xs font-medium text-gray-600 transition">
                                    Edit Profil Admin
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-xs font-medium text-red-600 transition">
                                        Keluar Sistem
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            
            @else

            <div class="space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8 relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                    
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6 pt-2">
                        <div class="h-20 w-20 flex-shrink-0 bg-slate-100 rounded-2xl border border-slate-200 flex items-center justify-center text-3xl font-bold text-slate-600 uppercase shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        
                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-col md:flex-row items-center gap-2 md:gap-4 mb-2">
                                <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">{{ Auth::user()->name }}</h1>
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold uppercase rounded-full border border-blue-100 tracking-wider">
                                    PETUGAS
                                </span>
                            </div>
                            
                            <div class="flex flex-col md:flex-row items-center gap-3 text-sm text-gray-500 font-medium">
                                <span class="flex items-center gap-1.5">
                                     <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                     {{ Auth::user()->email }}
                                </span>
                                <span class="hidden md:inline text-gray-300">|</span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ \Carbon\Carbon::now()->format('d F Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="md:self-center">
                            @if(Auth::user()->is_active)
                                <div class="flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-xl border border-green-200">
                                    <span class="relative flex h-2.5 w-2.5">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                                    </span>
                                    <span class="text-xs font-bold uppercase tracking-wide">Verified Akun</span>
                                </div>
                            @else
                                <div class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 rounded-xl border border-red-200">
                                    <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                                    <span class="text-xs font-bold uppercase tracking-wide">Belum Diverifikasi</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="text-gray-800 font-bold text-lg mb-1">Informasi Akun</h3>
                            <p class="text-gray-500 text-sm mb-6">Data teknis pencatatan sistem.</p>

                            <div class="space-y-5">
                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-slate-100 text-slate-600 rounded-lg group-hover:bg-slate-200 transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold uppercase">Terdaftar Sejak</p>
                                            <p class="text-sm font-bold text-gray-800">{{ Auth::user()->created_at->format('d F Y') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-slate-100 text-slate-600 rounded-lg group-hover:bg-slate-200 transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold uppercase">Lama Bergabung</p>
                                            <p class="text-sm font-bold text-gray-800">{{ Auth::user()->created_at->diffForHumans(null, true) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-slate-100 text-slate-600 rounded-lg group-hover:bg-slate-200 transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold uppercase">Pembaruan Terakhir</p>
                                            <p class="text-sm font-bold text-gray-800">
                                                {{ Auth::user()->updated_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-2 text-xs text-gray-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Data tersinkronisasi otomatis.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                        <h3 class="text-gray-800 font-bold text-lg mb-1">Pengaturan Profil</h3>
                        <p class="text-gray-500 text-sm mb-6">Kelola data diri dan keamanan.</p>

                        <div class="space-y-3">
                            <a href="{{ route('profile.edit') }}" class="group block w-full p-4 rounded-xl border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-all cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-blue-100 text-blue-600 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800 group-hover:text-blue-700">Edit Data Diri</h4>
                                            <p class="text-xs text-gray-500">Ubah nama & profil</p>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-300 group-hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </a>

                            <a href="{{ route('profile.edit') }}" class="group block w-full p-4 rounded-xl border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-all cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-purple-100 text-purple-600 rounded-lg group-hover:bg-purple-600 group-hover:text-white transition">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800 group-hover:text-purple-700">Ganti Password</h4>
                                            <p class="text-xs text-gray-500">Amankan akun Anda</p>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-gray-300 group-hover:text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl shadow-lg p-6 text-white flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                <p class="text-xs font-bold text-slate-300 uppercase tracking-widest">Sesi Aktif</p>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Keamanan Sistem</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                Anda sedang login pada perangkat ini. Untuk keamanan data Petugas, pastikan selalu keluar (logout) setelah selesai menggunakan sistem.
                            </p>
                        </div>

                        <div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="group w-full py-3 bg-red-600 hover:bg-red-500 rounded-xl font-bold transition-all shadow-lg shadow-red-900/50 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 text-white/80 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar Sistem
                                </button>
                            </form>
                            <p class="text-center text-[10px] text-slate-500 mt-3">Diskominfo Padang &copy; {{ date('Y') }}</p>
                        </div>
                    </div> -->

                </div>
            </div>

            @endif
        </div>
    </div>
</x-app-layout>