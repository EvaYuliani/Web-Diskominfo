<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-black text-2xl text-slate-800 tracking-tight">{{ __('Laporan Programmer') }}</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Pantau kemajuan dan dokumentasi project e-Government.</p>
            </div>
            
            <a href="{{ route('reports.create') }}" 
               class="group inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-200 transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Buat Laporan Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms 
                     class="mb-6 flex items-center p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-lg shadow-sm">
                    <svg class="h-6 w-6 text-emerald-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-semibold text-emerald-800">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Pesan Error Validasi --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg shadow-sm">
                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ================= FILTER SECTION ================= --}}
            <div class="mb-8 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex flex-col lg:flex-row gap-6 justify-between items-start lg:items-center">
                    
                    {{-- Form Filter Waktu --}}
                    <form method="GET" action="{{ route('reports.index') }}" 
                          class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto items-end sm:items-center"
                          x-data="{ filterType: '{{ request('filter_type', '') }}' }">
                        
                        {{-- Hidden Input: Jaga filter 'me' jika user sedang dalam mode 'Laporan Saya' --}}
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif

                        {{-- 1. Dropdown Tipe Filter --}}
                        <div class="flex flex-col w-full sm:w-auto">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 ml-1">Periode</label>
                            <div class="relative">
                                <select name="filter_type" x-model="filterType"
                                        class="appearance-none w-full sm:w-40 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer transition-colors hover:bg-slate-100">
                                    <option value="">Semua</option>
                                    <option value="day">Harian</option>
                                    <option value="month">Bulanan</option>
                                    <option value="year">Tahunan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-500">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Input Dinamis --}}
                        <div class="w-full sm:w-auto flex flex-col">
                            <label x-show="filterType" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 ml-1" x-text="filterType === 'day' ? 'Pilih Tanggal' : (filterType === 'month' ? 'Pilih Bulan' : 'Pilih Tahun')"></label>
                            
                            {{-- Input Harian --}}
                            <div x-show="filterType === 'day'" style="display: none;">
                                <input type="date" name="search_date" value="{{ request('search_date') }}"
                                       class="w-full sm:w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-600 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                            </div>

                            {{-- Input Bulanan --}}
                            <div x-show="filterType === 'month'" style="display: none;">
                                <input type="month" name="search_month" value="{{ request('search_month') }}"
                                       class="w-full sm:w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-600 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                            </div>

                            {{-- Input Tahunan --}}
                            <div x-show="filterType === 'year'" style="display: none;">
                                <select name="search_year" 
                                        class="w-full sm:w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-600 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer">
                                    <option value="">Pilih Tahun</option>
                                    @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{ $i }}" {{ request('search_year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{-- 3. Tombol Aksi --}}
                        <div class="flex gap-2 w-full sm:w-auto mt-auto">
                            <button type="submit" x-show="filterType"
                                    class="px-5 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-200 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                Cari
                            </button>

                            @if(request('filter_type'))
                                <a href="{{ route('reports.index', request()->only(['filter'])) }}" 
                                   class="px-4 py-2 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 hover:text-slate-700 transition font-bold text-sm border border-slate-200"
                                   title="Reset Filter Waktu">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    {{-- Filter Admin & Rekap --}}
                    @if(Auth::user()->role === 'admin')
                    <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto border-t lg:border-t-0 border-slate-100 pt-4 lg:pt-0">
                        
                        {{-- Toggle Filter Admin --}}
                        <div class="bg-slate-100 p-1 rounded-xl flex w-full sm:w-auto">
                            <a href="{{ route('reports.index', array_merge(request()->except('filter'), ['filter' => null])) }}" 
                               class="flex-1 sm:flex-none text-center px-4 py-2 rounded-lg text-xs font-bold transition-all {{ !request('filter') ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                Semua Laporan
                            </a>
                            <a href="{{ route('reports.index', array_merge(request()->except('filter'), ['filter' => 'me'])) }}" 
                               class="flex-1 sm:flex-none text-center px-4 py-2 rounded-lg text-xs font-bold transition-all {{ request('filter') === 'me' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                Laporan Saya
                            </a>
                        </div>

                       
                    </div>
                    @endif

                </div>
            </div>
            {{-- ================= END FILTER SECTION ================= --}}


            {{-- Grid Laporan --}}
            @if($reports->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($reports as $report)
                    <div class="group bg-white rounded-2xl border border-slate-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] hover:shadow-xl hover:border-indigo-100 transition-all duration-300 flex flex-col h-full transform hover:-translate-y-1 relative overflow-hidden"
                         x-data="{ showRevisionModal: false }">
                        
                        {{-- Status Bar --}}
                        <div class="absolute top-0 left-0 w-full h-1 
                            {{ $report->status == 'submitted' ? 'bg-gradient-to-r from-emerald-400 to-teal-500' : 
                              ($report->status == 'needs_revision' ? 'bg-gradient-to-r from-rose-500 to-red-600' : 'bg-gradient-to-r from-amber-300 to-orange-400') }}">
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Periode</span>
                                    <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded-md mt-1">{{ $report->periode }}</span>
                                </div>
                                
                                {{-- Badge Status --}}
                                @if($report->status == 'submitted')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Final
                                    </span>
                                @elseif($report->status == 'needs_revision')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-100 animate-pulse">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Perlu Revisi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Draft
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold text-slate-800 leading-snug mb-3 group-hover:text-indigo-600 transition-colors line-clamp-2" title="{{ $report->project_name }}">
                                {{ $report->project_name }}
                            </h3>

                            {{-- Catatan Revisi --}}
                            @if($report->status == 'needs_revision' && $report->revision_notes)
                                <div class="mb-4 p-4 bg-rose-50 border border-rose-100 rounded-xl relative group/note">
                                    <div class="flex items-start gap-3">
                                        <div class="shrink-0 w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-500">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        </div>
                                        <div class="flex-1">
                                            <span class="text-xs font-bold uppercase text-rose-600 tracking-wide">Catatan Admin</span>
                                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">"{{ $report->revision_notes }}"</p>
                                        </div>
                                    </div>

                                    @if(Auth::user()->role === 'admin')
                                        <button @click="showRevisionModal = true" 
                                                class="absolute top-2 right-2 p-1.5 bg-white rounded-lg text-slate-400 hover:text-indigo-600 hover:shadow-sm border border-transparent hover:border-indigo-100 transition" 
                                                title="Ubah Catatan">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-auto pt-4 border-t border-slate-50 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 text-xs font-bold ring-2 ring-white shadow-sm">
                                    {{ substr($report->user->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Penulis</span>
                                    <span class="text-xs font-semibold text-slate-700 truncate max-w-[120px]">{{ $report->user->name }}</span>
                                </div>
                            </div>
                            
                            <div class="mt-3 flex items-center justify-between text-xs">
                                {{-- Info OPD --}}
                                <div class="text-slate-500">
                                    <span class="font-medium text-slate-400">OPD:</span> 
                                    <span class="truncate max-w-[100px] inline-block align-bottom">{{ $report->opd_pengusul }}</span>
                                </div>

                                {{-- Info Tanggal Dibuat --}}
                                <div class="flex items-center gap-1.5 text-slate-400" title="Dibuat pada tanggal">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="font-medium">{{ $report->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100 flex items-center justify-between gap-2">
                            
                            {{-- Download PDF --}}
                            <a href="{{ route('reports.download', $report->id) }}" target="_blank" 
                               class="flex-1 inline-flex justify-center items-center gap-2 px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:shadow-sm transition-all group/btn" 
                               title="Download PDF">
                                <svg class="w-4 h-4 text-slate-400 group-hover/btn:text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>PDF</span>
                            </a>

                            {{-- Admin Actions --}}
                            @if(Auth::user()->role === 'admin' && $report->status == 'needs_revision')
                                <form action="{{ route('reports.cancel_revision', $report->id) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan status revisi? Laporan akan kembali dianggap Final/Submitted.');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="px-3 py-2 bg-slate-100 text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-200 transition text-xs font-bold flex items-center gap-1 shadow-sm" 
                                            title="Batalkan Revisi (Kembalikan ke Final)">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                        </svg>
                                        Batal
                                    </button>
                                </form>
                            @endif

                            @if(Auth::user()->role === 'admin' && $report->status == 'submitted')
                                <button @click="showRevisionModal = true" 
                                        class="px-3 py-2 bg-white text-rose-600 border border-rose-200 rounded-lg hover:bg-rose-50 transition text-xs font-bold flex items-center gap-1 shadow-sm hover:shadow-md" 
                                        title="Minta Revisi">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    Revisi
                                </button>
                            @endif

                            {{-- User/Owner Actions --}}
                            @if(Auth::id() == $report->user_id)
                                <a href="{{ route('reports.edit', $report->id) }}" 
                                   class="px-3 py-2 rounded-lg transition border text-xs font-bold flex items-center gap-1 {{ $report->status == 'needs_revision' ? 'bg-indigo-600 text-white hover:bg-indigo-700 border-transparent shadow-md shadow-indigo-200' : 'bg-amber-50 text-amber-600 border-amber-100 hover:bg-amber-100' }}" 
                                   title="Edit Laporan">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    @if($report->status == 'needs_revision') 
                                        Perbaiki 
                                    @elseif($report->status == 'submitted')
                                        Edit Data
                                    @else 
                                        Edit 
                                    @endif
                                </a>
                            @endif

                            @if($report->status == 'draft' && Auth::id() == $report->user_id)
                                <form action="{{ route('reports.submit', $report->id) }}" method="POST" onsubmit="return confirm('Upload laporan ini? Data akan dikirim ke admin.');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 hover:scale-105 transition border border-indigo-100" title="Upload ke Admin">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    </button>
                                </form>
                            @endif

                            {{-- Delete Button --}}
                            @if(Auth::id() === $report->user_id || Auth::user()->role === 'admin')
                            <form action="{{ route('reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-white text-slate-400 border border-slate-200 rounded-lg hover:text-red-500 hover:bg-red-50 hover:border-red-100 transition" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                            @endif

                        </div>

                        {{-- Modal Revisi (Admin Only) --}}
                        @if(Auth::user()->role === 'admin')
                        <template x-teleport="body">
                            <div x-show="showRevisionModal" style="display: none;" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                                
                                <div @click.away="showRevisionModal = false" 
                                     class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all scale-100">
                                    
                                    <div class="bg-rose-50 px-6 py-4 border-b border-rose-100 flex items-center gap-4">
                                        <div class="bg-white p-2 rounded-full shadow-sm">
                                            <svg class="w-6 h-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-black text-slate-800">
                                                {{ $report->status == 'needs_revision' ? 'Ubah Catatan Revisi' : 'Permintaan Revisi' }}
                                            </h3>
                                            <p class="text-xs text-slate-500 font-medium">Kirim catatan perbaikan ke penulis.</p>
                                        </div>
                                        <button @click="showRevisionModal = false" class="ml-auto text-slate-400 hover:text-slate-600 transition">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                    
                                    <form action="{{ route('reports.revision', $report->id) }}" method="POST" x-data="{ loading: false }" @submit="loading = true">
                                        @csrf
                                        @method('PATCH')
                                        
                                        <div class="p-6">
                                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                                Detail Catatan Revisi <span class="text-rose-500">*</span>
                                            </label>
                                            <div class="relative">
                                                <textarea name="revision_notes" rows="5" required 
                                                    placeholder="Jelaskan secara rinci bagian yang perlu diperbaiki."
                                                    class="w-full rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 text-sm shadow-sm placeholder:text-slate-400 resize-none p-4">{{ $report->revision_notes }}</textarea>
                                            </div>
                                            <p class="text-xs text-slate-400 mt-2 text-right">Maksimal 1000 karakter</p>
                                        </div>

                                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                                            <button type="button" @click="showRevisionModal = false" 
                                                    class="px-5 py-2.5 text-slate-600 font-bold hover:bg-white hover:text-slate-800 rounded-xl border border-transparent hover:border-slate-200 transition text-sm">
                                                Batal
                                            </button>
                                            
                                            <button type="submit" :disabled="loading"
                                                    class="px-5 py-2.5 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 shadow-lg shadow-rose-200 transition text-sm flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                                                
                                                <span x-show="!loading" class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                                    {{ $report->status == 'needs_revision' ? 'Simpan Perubahan' : 'Kirim Revisi' }}
                                                </span>

                                                <span x-show="loading" style="display: none;" class="flex items-center gap-2">
                                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    Memproses...
                                                </span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </template>
                        @endif

                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10 px-4">
                    {{ $reports->links() }}
                </div>
            @else
                {{-- State Kosong --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg mb-6 border border-slate-50">
                        <div class="w-20 h-20 bg-indigo-50 rounded-full flex items-center justify-center animate-pulse">
                            <svg class="w-10 h-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-2">Belum ada laporan ditemukan</h3>
                    <p class="text-slate-500 mb-8 max-w-md mx-auto leading-relaxed">
                        Data laporan masih kosong untuk filter yang Anda pilih. Silakan buat laporan baru untuk memulai.
                    </p>
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-indigo-600 rounded-xl font-bold text-white hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition hover:-translate-y-1">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Buat Laporan Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>