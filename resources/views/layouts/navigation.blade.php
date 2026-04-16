<nav class="flex flex-col h-full bg-white relative">
    
    <div class="h-20 flex items-center px-6 border-b border-slate-100">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group w-full">
            <div class="relative shrink-0">
                <div class="absolute inset-0 bg-indigo-400 rounded-xl blur opacity-20 group-hover:opacity-40 transition-opacity duration-500"></div>
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 relative z-10">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="font-extrabold text-lg text-slate-800 tracking-tight leading-none group-hover:text-indigo-600 transition-colors duration-300 truncate">DISKOMINFO</span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1 truncate">Management App</span>
            </div>
        </a>
    </div>

    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar">
        
        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">Menu Utama</p>

        {{-- [MENU] Dashboard: Semua Role Bisa Akses --}}
        <a href="{{ route('dashboard') }}" 
           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300 
           {{ request()->routeIs('dashboard') 
                ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' 
                : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-colors {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"/>
            </svg>
            <span>Dashboard</span>
            @if(request()->routeIs('dashboard')) <span class="ml-auto block w-1.5 h-1.5 rounded-full bg-indigo-600"></span> @endif
        </a>
      
        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'programmer')
        <a href="{{ route('reports.index') }}" 
           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300 
           {{ request()->routeIs('reports.*') 
                ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' 
                : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-colors {{ request()->routeIs('reports.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Laporan Programmer</span>
            @if(request()->routeIs('reports.*')) <span class="ml-auto block w-1.5 h-1.5 rounded-full bg-indigo-600"></span> @endif
        </a>
        @endif

        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'karyawan')
        <a href="{{ route('laporan-karyawan.index') }}" 
           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300 
           {{ request()->routeIs('laporan-karyawan.*') 
                ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' 
                : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 hover:translate-x-1' }}">
            <svg class="w-5 h-5 transition-colors {{ request()->routeIs('laporan-karyawan.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span>Laporan Karyawan</span>
            @if(request()->routeIs('laporan-karyawan.*')) <span class="ml-auto block w-1.5 h-1.5 rounded-full bg-indigo-600"></span> @endif
        </a>
        @endif

        {{-- [MENU] Kelola User: Hanya untuk Admin --}}
        @if(Auth::user()->role === 'admin')
            <div class="pt-6">
                <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">Administrator</p>
                <a href="{{ route('admin.users') }}" 
                   class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300 
                   {{ request()->routeIs('admin.users') 
                        ? 'bg-indigo-50 text-indigo-600 shadow-sm ring-1 ring-indigo-100' 
                        : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 hover:translate-x-1' }}">
                    <svg class="w-5 h-5 transition-colors {{ request()->routeIs('admin.users') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Kelola User</span>
                    @if(request()->routeIs('admin.users')) <span class="ml-auto block w-1.5 h-1.5 rounded-full bg-indigo-600"></span> @endif
                </a>
            </div>
        @endif

    </div>

    <div class="border-t border-slate-100 p-4 bg-slate-50/50">
        <div class="flex items-center gap-3 mb-3 p-2 rounded-xl bg-white border border-slate-100 shadow-sm">
            <div class="relative shrink-0">
                <div class="w-9 h-9 rounded-full bg-slate-900 flex items-center justify-center text-white text-xs font-bold shadow-md">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full ring-2 ring-white bg-green-500"></span>
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-slate-500 truncate uppercase">{{ Auth::user()->role }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('profile.edit') }}" class="flex items-center justify-center gap-1.5 py-2 text-[10px] font-bold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 transition shadow-sm">
                Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-1.5 py-2 text-[10px] font-bold text-red-600 bg-white border border-slate-200 rounded-lg hover:bg-red-50 hover:border-red-100 transition shadow-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>