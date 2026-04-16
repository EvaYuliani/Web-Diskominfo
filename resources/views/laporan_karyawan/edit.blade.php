<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800">{{ __('Edit Laporan Karyawan') }}</h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Error Handling --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4">
                    <p class="font-bold text-red-700">Gagal Menyimpan:</p>
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('laporan-karyawan.update', $laporanKaryawan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- 1. DATA UMUM --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">1. Data Umum</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Pemohon (OPD)</label>
                                <input type="text" name="opd_pengusul" class="form-input" value="{{ old('opd_pengusul', $laporanKaryawan->opd_pengusul) }}" required>
                            </div>
                            <div>
                                <label class="form-label">Nama Layanan TI</label>
                                <input type="text" name="project_name" class="form-input" value="{{ old('project_name', $laporanKaryawan->project_name) }}" required>
                            </div>
                        </div>
                        
                        {{-- Deskripsi Singkat --}}
                        <div>
                            <label class="form-label">Deskripsi Singkat <span class="text-red-500">*</span></label>
                            <textarea name="description" rows="4" class="form-textarea" required>{{ old('description', $laporanKaryawan->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- 2. HASIL YANG DICAPAI --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg text-slate-800">2. Hasil yang Ingin Dicapai</h3>
                        <button type="button" onclick="addHasilRow()" class="btn-add">+ Baris</button>
                    </div>
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="p-2">Hasil</th>
                                <th class="p-2">Tipe</th>
                                <th class="p-2">Penyebaran</th>
                                <th class="p-2 w-10"></th>
                            </tr>
                        </thead>
                        <tbody id="hasilBody"></tbody>
                    </table>
                </div>

                {{-- 3. RENCANA & JADWAL --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg text-slate-800">3. Rencana & Jadwal</h3>
                        <button type="button" onclick="addJadwalRow()" class="btn-add">+ Baris</button>
                    </div>
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="p-2 w-1/4">Kegiatan</th>
                                <th class="p-2 w-1/6">Bulan Pelaksanaan</th>
                                <th class="p-2 text-center w-32">Minggu 1</th>
                                <th class="p-2 text-center w-32">Minggu 2</th>
                                <th class="p-2 text-center w-32">Minggu 3</th>
                                <th class="p-2 text-center w-32">Minggu 4</th>
                                <th class="p-2 w-10"></th>
                            </tr>
                        </thead>
                        <tbody id="jadwalBody"></tbody>
                    </table>
                </div>

                {{-- 4. AKTIVITAS --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg text-slate-800">4. Aktivitas yang Telah Dilakukan</h3>
                        <button type="button" onclick="addAktivitasRow()" class="btn-add">+ Baris</button>
                    </div>
                    <table class="w-full text-sm text-left">
                        <tbody id="aktivitasBody"></tbody>
                    </table>
                </div>

                {{-- 5. PENUTUP & DOKUMENTASI (DIPISAH) --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">5. Penutup & Dokumentasi</h3>
                    
                    {{-- Penutup --}}
                    <div class="mb-8">
                        <label class="form-label">Kata Penutup / Kesimpulan Akhir</label>
                        <textarea name="penutup" rows="4" class="form-textarea">{{ old('penutup', $laporanKaryawan->penutup) }}</textarea>
                    </div>

                    {{-- =============================================== --}}
                    {{-- BAGIAN A: DOKUMENTASI / DESIGN                  --}}
                    {{-- =============================================== --}}
                    <div class="mb-8 border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                        <h4 class="font-bold text-indigo-700 mb-3 uppercase text-xs tracking-wider border-b border-indigo-100 pb-2">Bagian A: Dokumentasi (Design)</h4>
                        
                        {{-- Menampilkan Foto Dokumentasi Lama --}}
                        @php
                            $fotoDok = $laporanKaryawan->images->filter(function($img){ return $img->tipe == 'dokumentasi' || $img->tipe == null; });
                        @endphp

                        @if($fotoDok->count() > 0)
                            <div class="mb-4">
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Foto Tersimpan (Centang untuk hapus):</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    @foreach($fotoDok as $img)
                                        <div class="relative group border border-slate-200 p-1 rounded-lg bg-white">
                                            <div class="aspect-square rounded overflow-hidden bg-slate-100 relative">
                                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                                <label class="absolute inset-0 bg-red-500/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer text-white font-bold text-xs">
                                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="hidden peer">
                                                    <span class="peer-checked:hidden">Hapus</span>
                                                    <span class="hidden peer-checked:inline">Akan Dihapus</span>
                                                </label>
                                            </div>
                                            <div class="absolute top-1 right-1 w-3 h-3 rounded-full bg-red-500 border border-white hidden peer-checked:block"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Upload Dokumentasi Baru --}}
                        <div class="bg-white p-3 rounded-lg border border-dashed border-indigo-300 text-center">
                            <label class="block font-bold text-indigo-700 text-sm mb-1">Upload Foto Design / Dokumentasi Baru</label>
                            <input type="file" name="images_dokumentasi[]" multiple class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">Bisa pilih banyak sekaligus (Ctrl+Click)</p>
                        </div>
                    </div>

                    {{-- =============================================== --}}
                    {{-- BAGIAN B: REALISASI                             --}}
                    {{-- =============================================== --}}
                    <div class="mb-8 border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                        <h4 class="font-bold text-emerald-700 mb-3 uppercase text-xs tracking-wider border-b border-emerald-100 pb-2">Bagian B: Realisasi</h4>
                        
                        {{-- Menampilkan Foto Realisasi Lama --}}
                        @php
                            $fotoReal = $laporanKaryawan->images->where('tipe', 'realisasi');
                        @endphp

                        @if($fotoReal->count() > 0)
                            <div class="mb-4">
                                <label class="text-xs font-bold text-slate-500 mb-2 block">Foto Tersimpan (Centang untuk hapus):</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    @foreach($fotoReal as $img)
                                        <div class="relative group border border-slate-200 p-1 rounded-lg bg-white">
                                            <div class="aspect-square rounded overflow-hidden bg-slate-100 relative">
                                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                                <label class="absolute inset-0 bg-red-500/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer text-white font-bold text-xs">
                                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="hidden peer">
                                                    <span class="peer-checked:hidden">Hapus</span>
                                                    <span class="hidden peer-checked:inline">Akan Dihapus</span>
                                                </label>
                                            </div>
                                            <div class="absolute top-1 right-1 w-3 h-3 rounded-full bg-red-500 border border-white hidden peer-checked:block"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Upload Realisasi Baru --}}
                        <div class="bg-white p-3 rounded-lg border border-dashed border-emerald-300 text-center">
                            <label class="block font-bold text-emerald-700 text-sm mb-1">Upload Foto Realisasi Baru</label>
                            <input type="file" name="images_realisasi[]" multiple class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">Bisa pilih banyak sekaligus (Ctrl+Click)</p>
                        </div>
                    </div>

                    {{-- Tanda Tangan --}}
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div>
                            <label class="form-label">Lokasi TTD</label>
                            <input type="text" name="location" value="{{ old('location', $laporanKaryawan->location) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="signature_date" value="{{ old('signature_date', $laporanKaryawan->signature_date ? \Carbon\Carbon::parse($laporanKaryawan->signature_date)->format('Y-m-d') : '') }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Nama Penanda Tangan</label>
                            <input type="text" name="author_name" value="{{ old('author_name', $laporanKaryawan->author_name) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">NIP</label>
                            <input type="text" name="author_nip" value="{{ old('author_nip', $laporanKaryawan->author_nip) }}" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="author_position" value="{{ old('author_position', $laporanKaryawan->author_position) }}" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Scan TTD (Upload jika ingin mengganti)</label>
                            @if($laporanKaryawan->signature_image)
                                <div class="mb-2 text-xs text-slate-500 flex items-center gap-2">
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded">TTD Sudah Ada</span>
                                </div>
                            @endif
                            <input type="file" name="signature_image" class="block w-full text-sm">
                        </div>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-4 pb-20">
                    <button type="submit" name="action" value="draft" class="px-6 py-2 bg-slate-200 rounded-lg font-bold hover:bg-slate-300 transition">Simpan Draft</button>
                    <button type="submit" name="action" value="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-bold shadow-lg hover:bg-indigo-700 transition" onclick="return confirm('Simpan perubahan dan kirim laporan?')">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CSS --}}
    <style>
        .form-label { display: block; font-weight: bold; font-size: 0.9rem; margin-bottom: 0.5rem; color: #374151; }
        .form-input, .form-textarea { width: 100%; border-radius: 0.5rem; border: 1px solid #d1d5db; padding: 0.5rem; }
        .btn-add { background: #e0e7ff; color: #4338ca; padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: bold; }
        .table-input { width: 100%; background: transparent; border: none; padding: 0.5rem; }
        .table-input:focus { outline: 2px solid #6366f1; background: #fff; }
        
        /* Style kotak input M1 M2 M3 M4 (Ada 2 Tipe Sekarang) */
        .minggu-input { 
            width: 100%; 
            border: 1px solid #d1d5db; 
            border-radius: 0.25rem; 
            padding: 0.3rem 0.5rem; 
            font-size: 0.75rem; 
            text-align: center;
        }
        .minggu-input:focus { outline: none; border-color: #6366f1; background-color: #fff; }
    </style>

    {{-- SCRIPTS --}}
    <script>
        let hCount=0, jCount=0, aCount=0;

        // Ambil Data Lama dari Controller
        const existingHasil = @json($laporanKaryawan->table_hasil ?? []);
        const existingJadwal = @json($laporanKaryawan->table_jadwal ?? []);
        const existingAktivitas = @json($laporanKaryawan->table_aktivitas ?? []);

        function addHasilRow(data = null) {
            document.getElementById('hasilBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b">
                    <td><input name="table_hasil[${hCount}][hasil]" class="table-input" placeholder="Hasil..." value="${data ? data.hasil : ''}"></td>
                    <td><input name="table_hasil[${hCount}][tipe]" class="table-input" placeholder="Hardware/Software" value="${data ? data.tipe : ''}"></td>
                    <td><input name="table_hasil[${hCount}][penyebaran]" class="table-input" placeholder="Keterangan" value="${data ? data.penyebaran : ''}"></td>
                    <td class="text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            hCount++;
        }

        // LOGIKA PENAMBAHAN BARIS JADWAL YANG SUDAH DISESUAIKAN DENGAN CREATE
        function addJadwalRow(data = null) {
            const sel = (val) => (data && data.bulan == val) ? 'selected' : '';

            document.getElementById('jadwalBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b align-top">
                    <td class="p-1"><input name="table_jadwal[${jCount}][kegiatan]" class="table-input" placeholder="Nama Kegiatan..." value="${data ? data.kegiatan : ''}" required></td>
                    <td class="p-1">
                        <select name="table_jadwal[${jCount}][bulan]" class="w-full text-sm border-0 bg-transparent py-2 cursor-pointer">
                            <option value="1" ${sel('1')}>Januari</option>
                            <option value="2" ${sel('2')}>Februari</option>
                            <option value="3" ${sel('3')}>Maret</option>
                            <option value="4" ${sel('4')}>April</option>
                            <option value="5" ${sel('5')}>Mei</option>
                            <option value="6" ${sel('6')}>Juni</option>
                            <option value="7" ${sel('7')}>Juli</option>
                            <option value="8" ${sel('8')}>Agustus</option>
                            <option value="9" ${sel('9')}>September</option>
                            <option value="10" ${sel('10')}>Oktober</option>
                            <option value="11" ${sel('11')}>November</option>
                            <option value="12" ${sel('12')}>Desember</option>
                        </select>
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m1]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project" value="${data ? (data.jml_m1 || '') : ''}">
                        <input type="text" name="table_jadwal[${jCount}][ket_m1]" class="minggu-input" placeholder="Keterangan" value="${data ? (data.ket_m1 || '') : ''}">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m2]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project" value="${data ? (data.jml_m2 || '') : ''}">
                        <input type="text" name="table_jadwal[${jCount}][ket_m2]" class="minggu-input" placeholder="Keterangan" value="${data ? (data.ket_m2 || '') : ''}">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m3]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project" value="${data ? (data.jml_m3 || '') : ''}">
                        <input type="text" name="table_jadwal[${jCount}][ket_m3]" class="minggu-input" placeholder="Keterangan" value="${data ? (data.ket_m3 || '') : ''}">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m4]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project" value="${data ? (data.jml_m4 || '') : ''}">
                        <input type="text" name="table_jadwal[${jCount}][ket_m4]" class="minggu-input" placeholder="Keterangan" value="${data ? (data.ket_m4 || '') : ''}">
                    </td>
                    <td class="text-center align-middle"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            jCount++;
        }

        function addAktivitasRow(data = null) {
            document.getElementById('aktivitasBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b">
                    <td class="w-8 text-center text-gray-400 font-bold">#</td>
                    <td><input name="table_aktivitas[${aCount}][aktivitas]" class="table-input" placeholder="Aktivitas..." value="${data ? data.aktivitas : ''}"></td>
                    <td class="w-10 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            aCount++;
        }

        // LOAD DATA SAAT HALAMAN DIBUKA
        document.addEventListener('DOMContentLoaded', function() {
            if (existingHasil.length > 0) existingHasil.forEach(item => addHasilRow(item));
            else addHasilRow();

            if (existingJadwal.length > 0) existingJadwal.forEach(item => addJadwalRow(item));
            else addJadwalRow();

            if (existingAktivitas.length > 0) existingAktivitas.forEach(item => addAktivitasRow(item));
            else addAktivitasRow();
        });
    </script>
</x-app-layout>