<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-extrabold text-2xl text-slate-800 tracking-tight leading-tight">
                {{ __('User Management') }}
            </h2>
            <p class="text-xs text-slate-500 font-medium">Monitoring data petugas dan hak akses sistem.</p>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F8FAFC] min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- WIDGET STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                {{-- Total Petugas --}}
                <div class="group bg-white p-4 rounded-2xl shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-slate-100 flex items-center justify-between hover:border-blue-200 transition-all duration-300">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Petugas</p>
                            <h3 class="text-xl font-black text-slate-800">{{ \App\Models\User::where('role', '!=', 'admin')->count() }}</h3>
                        </div>
                    </div>
                </div>

                {{-- Petugas Aktif --}}
                <div class="group bg-white p-4 rounded-2xl shadow-[0_2px_10px_-3px_rgba(16,185,129,0.1)] border border-slate-100 flex items-center justify-between hover:border-emerald-200 transition-all duration-300">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Petugas Aktif</p>
                            <h3 class="text-xl font-black text-slate-800">
                                {{ \App\Models\User::where('role', '!=', 'admin')->where('is_active', 1)->count() }}
                            </h3>
                        </div>
                    </div>
                    <div class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </div>
                </div>

                {{-- Perlu Review --}}
                <div class="group bg-white p-4 rounded-2xl shadow-[0_2px_10px_-3px_rgba(245,158,11,0.1)] border border-slate-100 flex items-center justify-between hover:border-amber-200 transition-all duration-300">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perlu Review</p>
                            <h3 class="text-xl font-black text-slate-800">
                                {{ \App\Models\User::where('role', '!=', 'admin')->where('is_active', 0)->count() }}
                            </h3>
                        </div>
                    </div>
                    @if(\App\Models\User::where('role', '!=', 'admin')->where('is_active', 0)->count() > 0)
                        <span class="text-[10px] font-bold text-amber-600 bg-amber-100 px-2 py-0.5 rounded-full">Action</span>
                    @endif
                </div>
            </div>

            {{-- FILTER PENCARIAN --}}
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-200 sticky top-4 z-30 backdrop-blur-md bg-white/90">
                <form id="filterForm" method="GET" action="{{ route('admin.users') }}" class="flex flex-col md:flex-row gap-2">
                    
                    <div class="flex-1 relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                            name="search" 
                            id="searchInput"
                            value="{{ request('search') }}" 
                            class="block w-full pl-11 pr-4 py-3 bg-transparent border-transparent text-slate-800 text-sm font-semibold rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-slate-50 transition-all placeholder-slate-400" 
                            placeholder="Cari user (nama/email)..."
                            oninput="autoSearch()">
                    </div>

                    <div class="w-full md:w-48 relative border-t md:border-t-0 md:border-l border-slate-100 md:pl-2">
                        <div class="absolute inset-y-0 left-2 md:left-4 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        </div>
                        <select name="status" onchange="document.getElementById('filterForm').submit()" 
                            class="block w-full pl-10 pr-8 py-3 bg-transparent border-transparent text-slate-600 text-sm font-bold rounded-xl focus:ring-2 focus:ring-blue-500 cursor-pointer hover:bg-slate-50 transition-colors">
                            <option value="" {{ request('status') === null ? 'selected' : '' }}>Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </form>
            </div>

            {{-- TABEL USER --}}
            <div class="bg-white rounded-2xl shadow-[0_5px_20px_rgba(0,0,0,0.03)] border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Identitas User</th>
                                <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Role Info</th>
                                <th class="px-6 py-5 text-[11px] text-center font-extrabold text-slate-400 uppercase tracking-widest">Akses Login</th>
                                <th class="px-6 py-5 text-[11px] text-right font-extrabold text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($users as $user)
                            <tr class="group hover:bg-slate-50 transition-colors duration-200">
                                
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        @php
                                            $gradients = ['from-indigo-500 to-blue-500', 'from-emerald-400 to-teal-500', 'from-orange-400 to-red-500'];
                                            $bg = $gradients[$user->id % 3];
                                        @endphp
                                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br {{ $bg }} flex items-center justify-center text-white text-sm font-bold shadow-md shadow-slate-200">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-800">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-500 font-medium">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-start gap-1">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide {{ $user->role === 'admin' ? 'bg-slate-800 text-white' : 'bg-indigo-50 text-indigo-600 border border-indigo-100' }}">
                                            {{ $user->role }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-mono">
                                            Reg: {{ $user->created_at->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" 
                                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-200' }}" 
                                            role="switch"
                                            title="Klik untuk ubah status">
                                            <span aria-hidden="true" 
                                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $user->is_active ? 'translate-x-5' : 'translate-x-0' }}">
                                            </span>
                                        </button>
                                    </form>
                                    <span class="text-[9px] font-bold uppercase tracking-wider {{ $user->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                        {{ $user->is_active ? 'Active' : 'Offline' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.users.reset', $user->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" 
                                            onclick="return confirm('Reset password user ini menjadi default (password123)?')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-600 text-[11px] font-bold rounded-lg hover:bg-slate-50 hover:border-slate-300 hover:text-slate-900 transition-all shadow-sm group-hover:shadow-md">
                                            <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                            Reset Pass
                                        </button>
                                    </form>
                                </td>

                            </tr>
                            @endforeach

                            @if($users->isEmpty())
                            <tr>
                                <td colspan="4" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-800">User Tidak Ditemukan</h3>
                                        <p class="text-xs text-slate-500 mt-1">Gunakan kata kunci lain atau reset filter.</p>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $users->withQueryString()->links() }}
            </div>

        </div>
    </div>

    <script>
        let timeout = null;
        function autoSearch() {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                document.getElementById('filterForm').submit();
            }, 500); 
        }
    </script>
</x-app-layout>