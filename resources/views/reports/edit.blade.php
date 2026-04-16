<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('reports.index') }}" class="p-2 bg-white rounded-lg border border-slate-200 hover:text-indigo-600 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <div>
                <h2 class="font-black text-2xl text-slate-800 tracking-tight">Edit Laporan</h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Perbarui data laporan sebelum dikirim ke Admin.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <div>
                        <h3 class="font-bold text-red-800 text-sm">Terdapat kesalahan pada inputan Anda:</h3>
                        <ul class="list-disc list-inside text-xs text-red-600 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-slate-100 shadow-lg mb-8 overflow-hidden">
                    <div class="bg-slate-50/50 px-8 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">1</div>
                        <h3 class="font-bold text-lg text-slate-800">Informasi Dasar Project</h3>
                    </div>
                    
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Nama Project</label>
                            <input type="text" name="project_name" value="{{ old('project_name', $report->project_name) }}" class="form-input @error('project_name') border-red-500 bg-red-50 @enderror">
                            @error('project_name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">OPD Pengusul</label>
                            <input type="text" name="opd_pengusul" value="{{ old('opd_pengusul', $report->opd_pengusul) }}" class="form-input @error('opd_pengusul') border-red-500 bg-red-50 @enderror">
                            @error('opd_pengusul') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Awal Pengerjaan</label>
                            <input type="date" name="start_date" value="{{ old('start_date', $report->start_date ? $report->start_date->format('Y-m-d') : '') }}" class="form-input @error('start_date') border-red-500 bg-red-50 @enderror">
                            @error('start_date') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Periode Laporan</label>
                            <input type="text" name="periode" value="{{ old('periode', $report->periode) }}" class="form-input @error('periode') border-red-500 bg-red-50 @enderror">
                            @error('periode') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-lg mb-8 overflow-hidden">
                    <div class="bg-slate-50/50 px-8 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">2</div>
                        <h3 class="font-bold text-lg text-slate-800">Ringkasan Eksekutif</h3>
                    </div>
                    <div class="p-8 space-y-5">
                        <div>
                            <label class="form-label">a. Deskripsi Project</label>
                            <textarea name="description" rows="3" class="form-textarea @error('description') border-red-500 bg-red-50 @enderror">{{ old('description', $report->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">b. Tujuan Pembangunan</label>
                            <textarea name="objectives" rows="3" class="form-textarea @error('objectives') border-red-500 bg-red-50 @enderror">{{ old('objectives', $report->objectives) }}</textarea>
                            @error('objectives') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">c. Manfaat Project</label>
                            <textarea name="benefits" rows="3" class="form-textarea @error('benefits') border-red-500 bg-red-50 @enderror">{{ old('benefits', $report->benefits) }}</textarea>
                            @error('benefits') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">d. Status Project Secara Umum</label>
                            <textarea name="status_summary" rows="3" class="form-textarea @error('status_summary') border-red-500 bg-red-50 @enderror">{{ old('status_summary', $report->status_summary) }}</textarea>
                            @error('status_summary') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-lg mb-8 overflow-hidden">
                    <div class="bg-slate-50/50 px-8 py-4 border-b border-slate-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">3</div>
                            <h3 class="font-bold text-lg text-slate-800">Rincian Kemajuan</h3>
                        </div>
                        <button type="button" onclick="addRow()" class="px-4 py-2 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100 hover:bg-indigo-100 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Tambah Baris
                        </button>
                    </div>
                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="px-4 py-3 w-1/4">Kegiatan</th>
                                    <th class="px-4 py-3">Timeline</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Persentase</th>
                                    <th class="px-4 py-3">Target Selesai</th>
                                    <th class="px-4 py-3">Catatan</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-lg mb-8 overflow-hidden">
                    <div class="bg-slate-50/50 px-8 py-4 border-b border-slate-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-sm">4</div>
                            <h3 class="font-bold text-lg text-slate-800">Dokumentasi (Foto)</h3>
                        </div>
                        <button type="button" onclick="addImageRow()" class="px-4 py-2 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg border border-purple-100 hover:bg-purple-100 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Tambah Foto Baru
                        </button>
                    </div>
                    
                    <div class="p-8">
                        @error('images.*') <p class="text-red-500 text-xs font-bold mb-4">{{ $message }}</p> @enderror

                        @if($report->images->count() > 0)
                            <div class="mb-6">
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Foto Tersimpan</h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                    @foreach($report->images as $img)
                                        <div class="relative group border border-slate-200 p-2 rounded-xl bg-slate-50">
                                            <div class="aspect-square rounded-lg overflow-hidden bg-white mb-2 relative">
                                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                                <label class="absolute inset-0 bg-red-500/80 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer text-white font-bold text-xs">
                                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="hidden peer">
                                                    <span class="peer-checked:hidden">Klik untuk Hapus</span>
                                                    <span class="hidden peer-checked:inline">Akan Dihapus</span>
                                                </label>
                                            </div>
                                            <p class="text-[10px] text-slate-500 truncate text-center">{{ $img->caption ?: 'Tanpa ket.' }}</p>
                                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full bg-red-500 border-2 border-white hidden peer-checked:block"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <hr class="border-slate-100 mb-6">
                        @endif

                        <div id="imageWrapper" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        </div>
                        <div id="emptyImgMsg" class="text-center py-4 {{ $report->images->count() > 0 ? 'hidden' : '' }}">
                            <p class="text-slate-400 text-sm italic">Belum ada foto baru ditambahkan.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-lg mb-8 overflow-hidden">
                    <div class="bg-slate-50/50 px-8 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-sm">5</div>
                        <h3 class="font-bold text-lg text-slate-800">Penutup</h3>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="col-span-2 md:col-span-1 space-y-4">
                            <label class="font-bold text-slate-700 block mb-2">Kesimpulan & Tindak Lanjut</label>
                            <div>
                                <label class="form-label text-xs">Kesimpulan Umum</label>
                                <textarea name="conclusion" rows="3" class="form-textarea @error('conclusion') border-red-500 bg-red-50 @enderror">{{ old('conclusion', $report->conclusion) }}</textarea>
                                @error('conclusion') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="form-label text-xs">Tindak Lanjut</label>
                                <textarea name="next_steps" rows="3" class="form-textarea @error('next_steps') border-red-500 bg-red-50 @enderror">{{ old('next_steps', $report->next_steps) }}</textarea>
                                @error('next_steps') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="col-span-2 md:col-span-1 bg-slate-50 p-6 rounded-xl border border-slate-200">
                            <h4 class="font-bold text-slate-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                Data Penanda Tangan
                            </h4>
                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="form-label text-xs">Lokasi</label>
                                        <input type="text" name="location" value="{{ old('location', $report->location) }}" class="form-input text-sm @error('location') border-red-500 @enderror">
                                    </div>
                                    <div>
                                        <label class="form-label text-xs">Tanggal</label>
                                        <input type="date" name="signature_date" value="{{ old('signature_date', $report->signature_date ? $report->signature_date->format('Y-m-d') : '') }}" class="form-input text-sm @error('signature_date') border-red-500 @enderror">
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Nama Lengkap</label>
                                    <input type="text" name="author_name" value="{{ old('author_name', $report->author_name) }}" class="form-input text-sm @error('author_name') border-red-500 @enderror">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Jabatan</label>
                                    <input type="text" name="author_position" value="{{ old('author_position', $report->author_position) }}" class="form-input text-sm @error('author_position') border-red-500 @enderror">
                                </div>
                                
                                <div class="pt-2">
                                    <label class="form-label text-xs">Scan TTD (Upload baru untuk mengganti)</label>
                                    @if($report->signature_image)
                                        <div class="mb-2 p-2 border border-slate-200 bg-white rounded-lg inline-block">
                                            <img src="{{ asset('storage/' . $report->signature_image) }}" class="h-12 w-auto">
                                            <p class="text-[10px] text-slate-400 mt-1 text-center">TTD Saat Ini</p>
                                        </div>
                                    @endif
                                    <input type="file" name="signature_image" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300">
                                    @error('signature_image') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fixed bottom-0 left-0 w-full bg-white border-t border-slate-200 p-4 z-40 md:pl-72 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
                    <div class="max-w-6xl mx-auto flex justify-end gap-4">
                        <button type="submit" name="action" value="draft" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition border border-slate-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Simpan Perubahan
                        </button>
                        <button type="submit" name="action" value="submit" class="px-6 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition flex items-center gap-2 transform hover:-translate-y-0.5" onclick="return confirm('Apakah Anda yakin data sudah benar? Laporan akan dikirim ke Admin.')">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                            Upload & Kirim
                        </button>
                    </div>
                </div>
                <div class="h-20"></div>

            </form>
        </div>
    </div>

    <style>
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.35rem; }
        .form-input { width: 100%; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; font-size: 0.9rem; transition: all 0.2s; }
        .form-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); outline: none; }
        .form-textarea { width: 100%; border-radius: 0.75rem; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; font-size: 0.9rem; transition: all 0.2s; }
        .form-textarea:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); outline: none; }
        .table-input { width: 100%; border: none; background: transparent; padding: 0.5rem; font-size: 0.85rem; border-radius: 0.375rem; }
        .table-input:focus { background: #f8fafc; outline: 2px solid #e2e8f0; }
    </style>

    <script>
        let rowCount = 0;
        let imgCount = 0;
        
        const oldData = @json(old('progress', $report->progress_table ?? []));

        function addRow(data = null) {
            const table = document.getElementById('tableBody');
            const row = document.createElement('tr');
            
            const val = data || { kegiatan: '', timeline: '', status: '', persentase: '', tgl_harapan: '', catatan: '' };

            row.className = "hover:bg-slate-50 transition";
            row.innerHTML = `
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][kegiatan]" value="${val.kegiatan || ''}" class="table-input" placeholder="Nama Kegiatan..." required></td>
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][timeline]" value="${val.timeline || ''}" class="table-input" placeholder="Contoh: 1-3 Nov" required></td>
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][status]" value="${val.status || ''}" class="table-input" placeholder="Selesai" required></td>
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][persentase]" value="${val.persentase || ''}" class="table-input" placeholder="100%" required></td>
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][tgl_harapan]" value="${val.tgl_harapan || ''}" class="table-input" placeholder="Tgl Selesai"></td>
                <td class="border-b border-slate-100 p-2"><input type="text" name="progress[${rowCount}][catatan]" value="${val.catatan || ''}" class="table-input" placeholder="-"></td>
                <td class="border-b border-slate-100 p-2 text-center">
                    <button type="button" onclick="this.closest('tr').remove()" class="p-1 text-slate-400 hover:text-red-500 transition rounded-full hover:bg-red-50">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </td>
            `;
            table.appendChild(row);
            rowCount++;
        }

        function addImageRow() {
            document.getElementById('emptyImgMsg').classList.add('hidden');
            const wrapper = document.getElementById('imageWrapper');
            const div = document.createElement('div');
            
            const previewId = `preview-${imgCount}`;
            
            div.className = 'relative group bg-slate-50 border border-slate-200 rounded-xl p-3 hover:shadow-md transition';
            div.innerHTML = `
                <div class="aspect-video bg-slate-200 rounded-lg mb-3 overflow-hidden flex items-center justify-center relative">
                    <img id="${previewId}" class="w-full h-full object-cover hidden">
                    <div id="${previewId}-placeholder" class="text-slate-400 flex flex-col items-center">
                        <svg class="w-8 h-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <span class="text-xs">Preview</span>
                    </div>
                </div>
                
                <input type="file" name="images[]" class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 mb-2" accept="image/*" onchange="previewImage(this, '${previewId}')">
                
                <input type="text" name="captions[]" placeholder="Keterangan foto..." class="w-full text-xs border border-slate-200 rounded-md p-1.5 focus:border-indigo-500 focus:ring-0">
                
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 p-1 bg-white rounded-full shadow text-slate-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            `;
            wrapper.appendChild(div);
            imgCount++;
        }

        function previewImage(input, imgId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(imgId);
                    const placeholder = document.getElementById(imgId + '-placeholder');
                    
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (oldData && Object.keys(oldData).length > 0) {
                const dataArray = Object.values(oldData);
                dataArray.forEach(item => addRow(item));
            } else {
                addRow();
            }
        });
    </script>
</x-app-layout>


