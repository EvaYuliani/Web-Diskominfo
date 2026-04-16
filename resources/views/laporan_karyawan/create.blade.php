<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800">{{ __('Buat Laporan Karyawan') }}</h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('laporan-karyawan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- 1. DATA UMUM & DESKRIPSI --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">1. Data Umum</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Pemohon (OPD)</label>
                                <input type="text" name="opd_pengusul" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label">Nama Layanan TI</label>
                                <input type="text" name="project_name" class="form-input" required>
                            </div>
                        </div>
                        
                        <div>
                            <label class="form-label">Deskripsi Singkat <span class="text-red-500">*</span></label>
                            <textarea name="description" rows="4" class="form-textarea" placeholder="Jelaskan secara singkat mengenai layanan ini..." required></textarea>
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

                {{-- 3. RENCANA & JADWAL (INPUT JUMLAH DI MASING-MASING MINGGU) --}}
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

                {{-- 5. PENUTUP & DOKUMENTASI --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">5. Penutup & Dokumentasi</h3>
                    
                    <div class="mb-6">
                        <label class="form-label">Kata Penutup / Kesimpulan Akhir</label>
                        <textarea name="penutup" rows="4" class="form-textarea" placeholder="Demikianlah laporan ini dibuat..."></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-indigo-50 p-4 rounded-xl border border-dashed border-indigo-300 text-center">
                            <label class="block font-bold text-indigo-700 mb-2 text-sm">1. Upload Foto Design / Dokumentasi</label>
                            <input type="file" name="images_dokumentasi[]" multiple class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-2">Bisa pilih banyak (Ctrl + Click)</p>
                        </div>
                        <div class="bg-emerald-50 p-4 rounded-xl border border-dashed border-emerald-300 text-center">
                            <label class="block font-bold text-emerald-700 mb-2 text-sm">2. Upload Foto Realisasi</label>
                            <input type="file" name="images_realisasi[]" multiple class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-2">Bisa pilih banyak (Ctrl + Click)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Lokasi TTD</label>
                            <input type="text" name="location" value="Padang" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="signature_date" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Nama Penanda Tangan</label>
                            <input type="text" name="author_name" value="{{ Auth::user()->name }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">NIP</label>
                            <input type="text" name="author_nip" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="author_position" class="form-input">
                        </div>
                        <div class="col-span-2">
                            <label class="form-label">Scan TTD (Opsional)</label>
                            <input type="file" name="signature_image" class="block w-full text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pb-20">
                    <button type="submit" name="action" value="draft" class="px-6 py-2 bg-slate-200 rounded-lg font-bold hover:bg-slate-300 transition">Simpan Draft</button>
                    <button type="submit" name="action" value="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-bold shadow-lg hover:bg-indigo-700 transition">Simpan & Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .form-label { display: block; font-weight: bold; font-size: 0.9rem; margin-bottom: 0.5rem; color: #374151; }
        .form-input, .form-textarea { width: 100%; border-radius: 0.5rem; border: 1px solid #d1d5db; padding: 0.5rem; }
        .btn-add { background: #e0e7ff; color: #4338ca; padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-size: 0.8rem; font-weight: bold; }
        .table-input { width: 100%; background: transparent; border: none; padding: 0.5rem; }
        .table-input:focus { outline: 2px solid #6366f1; background: #fff; }
        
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

    <script>
        let hCount=0, jCount=0, aCount=0;

        function addHasilRow() {
            document.getElementById('hasilBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b">
                    <td><input name="table_hasil[${hCount}][hasil]" class="table-input" placeholder="Hasil..."></td>
                    <td><input name="table_hasil[${hCount}][tipe]" class="table-input" placeholder="Hardware/Software"></td>
                    <td><input name="table_hasil[${hCount}][penyebaran]" class="table-input" placeholder="Keterangan"></td>
                    <td class="text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            hCount++;
        }

        // PERHATIKAN JS INI: SEKARANG ADA INPUT [jml_mX] DI SETIAP MINGGUNYA
        function addJadwalRow() {
            document.getElementById('jadwalBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b align-top">
                    <td class="p-1"><input name="table_jadwal[${jCount}][kegiatan]" class="table-input" placeholder="Nama Kegiatan..." required></td>
                    <td class="p-1">
                        <select name="table_jadwal[${jCount}][bulan]" class="w-full text-sm border-0 bg-transparent py-2 cursor-pointer">
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m1]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project">
                        <input type="text" name="table_jadwal[${jCount}][ket_m1]" class="minggu-input" placeholder="Keterangan">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m2]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project">
                        <input type="text" name="table_jadwal[${jCount}][ket_m2]" class="minggu-input" placeholder="Keterangan">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m3]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project">
                        <input type="text" name="table_jadwal[${jCount}][ket_m3]" class="minggu-input" placeholder="Keterangan">
                    </td>
                    <td class="p-1">
                        <input type="number" name="table_jadwal[${jCount}][jml_m4]" class="minggu-input mb-1 font-bold text-indigo-600" placeholder="Jml Project">
                        <input type="text" name="table_jadwal[${jCount}][ket_m4]" class="minggu-input" placeholder="Keterangan">
                    </td>
                    <td class="text-center align-middle"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            jCount++;
        }

        function addAktivitasRow() {
            document.getElementById('aktivitasBody').insertAdjacentHTML('beforeend', `
                <tr class="border-b">
                    <td class="w-8 text-center text-gray-400 font-bold">#</td>
                    <td><input name="table_aktivitas[${aCount}][aktivitas]" class="table-input" placeholder="Aktivitas..."></td>
                    <td class="w-10 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-red-500 font-bold">x</button></td>
                </tr>
            `);
            aCount++;
        }

        addHasilRow(); addJadwalRow(); addAktivitasRow();
    </script>
</x-app-layout>