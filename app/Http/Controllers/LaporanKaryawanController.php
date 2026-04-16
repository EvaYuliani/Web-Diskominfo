<?php

namespace App\Http\Controllers;

use App\Models\LaporanKaryawan;
use App\Models\LaporanKaryawanImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanKaryawan::with('user')->latest();

        // Filter Role (Admin/User)
        if (Auth::user()->role === 'admin') {
            if ($request->filter === 'me') {
                $query->where('user_id', Auth::id());
            } else {
                $query->whereIn('status', ['submitted', 'needs_revision']); 
            }
        } else {
            $query->where('user_id', Auth::id());
        }

        // Filter Waktu
        if ($request->filled('filter_type')) {
            switch ($request->filter_type) {
                case 'day':
                    if ($request->filled('search_date')) $query->whereDate('created_at', $request->search_date);
                    break;
                case 'month':
                    if ($request->filled('search_month')) {
                        $parts = explode('-', $request->search_month);
                        if (count($parts) == 2) $query->whereYear('created_at', $parts[0])->whereMonth('created_at', $parts[1]);
                    }
                    break;
                case 'year':
                    if ($request->filled('search_year')) $query->whereYear('created_at', $request->search_year);
                    break;
            }
        }

        $reports = $query->paginate(9)->withQueryString();
        return view('laporan_karyawan.index', compact('reports'));
    }

    public function create()
    {
        return view('laporan_karyawan.create');
    }

    public function store(Request $request)
    {
        $isDraft = $request->input('action') === 'draft';

        $rules = [
            'project_name'    => $isDraft ? 'nullable' : 'required|string|max:255',
            'opd_pengusul'    => $isDraft ? 'nullable' : 'required|string|max:255',
            
            // --- TAMBAHAN VALIDASI UNTUK TOTAL DOKUMEN PER MINGGU ---
            'total_m1'        => 'nullable|string',
            'total_m2'        => 'nullable|string',
            'total_m3'        => 'nullable|string',
            'total_m4'        => 'nullable|string',

            'description'     => $isDraft ? 'nullable' : 'required|string',
            'penutup'         => 'nullable|string',
            'table_hasil'     => 'nullable|array',
            'table_jadwal'    => 'nullable|array',
            'table_aktivitas' => 'nullable|array',
            'location'        => $isDraft ? 'nullable' : 'required|string|max:100',
            'signature_date'  => $isDraft ? 'nullable|date' : 'required|date',
            'author_name'     => $isDraft ? 'nullable' : 'required|string|max:255',
            'author_position' => $isDraft ? 'nullable' : 'required|string|max:255',
            'author_nip'      => 'nullable|string|max:50',
            
            // Validasi Foto (DIPISAH)
            'images_dokumentasi.*' => 'nullable|image|mimes:jpeg,png,jpg|max:10048', 
            'images_realisasi.*'   => 'nullable|image|mimes:jpeg,png,jpg|max:10048', 
            
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        $data = $request->validate($rules);
        $data['user_id'] = Auth::id();
        
        $data['table_hasil'] = $request->input('table_hasil', []);
        $data['table_jadwal'] = $request->input('table_jadwal', []);
        $data['table_aktivitas'] = $request->input('table_aktivitas', []);

        if ($isDraft) {
            $data['status'] = 'draft';
            $message = 'Laporan berhasil disimpan sebagai Draft.';
        } else {
            $data['status'] = 'submitted';
            $message = 'Laporan berhasil di-upload ke Admin.';
        }

        if ($request->hasFile('signature_image')) {
            $data['signature_image'] = $request->file('signature_image')->store('signatures', 'public');
        }

        $report = LaporanKaryawan::create($data);

        // 1. Simpan Foto DOKUMENTASI (Design)
        if ($request->hasFile('images_dokumentasi')) {
            foreach ($request->file('images_dokumentasi') as $image) {
                $path = $image->store('laporan_karyawan_docs', 'public');
                LaporanKaryawanImage::create([
                    'laporan_id' => $report->id,
                    'image_path' => $path,
                    'tipe'       => 'dokumentasi' // <--- Penanda Tipe
                ]);
            }
        }

        // 2. Simpan Foto REALISASI
        if ($request->hasFile('images_realisasi')) {
            foreach ($request->file('images_realisasi') as $image) {
                $path = $image->store('laporan_karyawan_docs', 'public');
                LaporanKaryawanImage::create([
                    'laporan_id' => $report->id,
                    'image_path' => $path,
                    'tipe'       => 'realisasi' // <--- Penanda Tipe
                ]);
            }
        }

        return redirect()->route('laporan-karyawan.index')->with('success', $message);
    }

    public function edit(LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::id() !== $laporanKaryawan->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengedit laporan ini.');
        }
        return view('laporan_karyawan.edit', compact('laporanKaryawan'));
    }

    public function update(Request $request, LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::id() !== $laporanKaryawan->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $isDraftAction = $request->input('action') === 'draft'; 

        $rules = [
            'project_name'    => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'opd_pengusul'    => $isDraftAction ? 'nullable' : 'required|string|max:255',
            
            // --- TAMBAHAN VALIDASI UNTUK TOTAL DOKUMEN PER MINGGU ---
            'total_m1'        => 'nullable|string',
            'total_m2'        => 'nullable|string',
            'total_m3'        => 'nullable|string',
            'total_m4'        => 'nullable|string',

            'description'     => $isDraftAction ? 'nullable' : 'required|string',
            'penutup'         => 'nullable|string',
            'table_hasil'     => 'nullable|array',
            'table_jadwal'    => 'nullable|array',
            'table_aktivitas' => 'nullable|array',
            'location'        => $isDraftAction ? 'nullable' : 'required|string|max:100',
            'signature_date'  => $isDraftAction ? 'nullable|date' : 'required|date',
            'author_name'     => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'author_position' => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'author_nip'      => 'nullable|string|max:50',
            
            // Validasi Foto (DIPISAH)
            'images_dokumentasi.*' => 'nullable|image|mimes:jpeg,png,jpg|max:10048', 
            'images_realisasi.*'   => 'nullable|image|mimes:jpeg,png,jpg|max:10048', 
            
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        $data = $request->validate($rules);
        
        $data['table_hasil'] = $request->input('table_hasil', []);
        $data['table_jadwal'] = $request->input('table_jadwal', []);
        $data['table_aktivitas'] = $request->input('table_aktivitas', []);

        if ($isDraftAction) {
            $data['status'] = 'draft';
            $message = 'Laporan disimpan sebagai Draft.';
        } else {
            $data['status'] = 'submitted';
            $data['revision_notes'] = null; 
            $message = 'Laporan berhasil diperbarui dan dikirim.';
        }

        if ($request->hasFile('signature_image')) {
            if ($laporanKaryawan->signature_image) {
                Storage::disk('public')->delete($laporanKaryawan->signature_image);
            }
            $data['signature_image'] = $request->file('signature_image')->store('signatures', 'public');
        }

        $laporanKaryawan->update($data);

        // 1. Simpan Foto DOKUMENTASI Baru
        if ($request->hasFile('images_dokumentasi')) {
            foreach ($request->file('images_dokumentasi') as $image) {
                $path = $image->store('laporan_karyawan_docs', 'public');
                LaporanKaryawanImage::create([
                    'laporan_id' => $laporanKaryawan->id,
                    'image_path' => $path,
                    'tipe'       => 'dokumentasi'
                ]);
            }
        }

        // 2. Simpan Foto REALISASI Baru
        if ($request->hasFile('images_realisasi')) {
            foreach ($request->file('images_realisasi') as $image) {
                $path = $image->store('laporan_karyawan_docs', 'public');
                LaporanKaryawanImage::create([
                    'laporan_id' => $laporanKaryawan->id,
                    'image_path' => $path,
                    'tipe'       => 'realisasi'
                ]);
            }
        }

        // Hapus Foto yang dipilih (Checkbox)
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = LaporanKaryawanImage::find($imageId);
                if ($img && $img->laporan_id == $laporanKaryawan->id) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }
        }

        return redirect()->route('laporan-karyawan.index')->with('success', $message);
    }

    // --- FITUR REVISI ---

    public function requestRevision(Request $request, LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $request->validate([
            'revision_notes' => 'required|string|max:1000',
        ]);

        $laporanKaryawan->update([
            'status' => 'needs_revision',
            'revision_notes' => $request->revision_notes,
        ]);

        return back()->with('success', 'Permintaan revisi berhasil dikirim ke pengguna.');
    }

    public function cancelRevision(LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        if ($laporanKaryawan->status !== 'needs_revision') {
            return back()->with('error', 'Laporan ini tidak dalam status revisi.');
        }

        $laporanKaryawan->update([
            'status' => 'submitted',
            'revision_notes' => null, 
        ]);

        return back()->with('success', 'Status revisi dibatalkan. Laporan kembali berstatus Final.');
    }

    public function submit(LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::id() !== $laporanKaryawan->user_id) abort(403);
        
        $laporanKaryawan->update([
            'status' => 'submitted',
            'revision_notes' => null
        ]);
        
        return back()->with('success', 'Laporan berhasil di-upload ke Admin!');
    }

    public function downloadPdf(LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::user()->role !== 'admin' && $laporanKaryawan->user_id !== Auth::id()) abort(403);

        $pdf = Pdf::loadView('laporan_karyawan.pdf', compact('laporanKaryawan'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->stream('Laporan-Layanan-TI-'.$laporanKaryawan->id.'.pdf');
    }

    public function destroy(LaporanKaryawan $laporanKaryawan)
    {
        if (Auth::user()->role !== 'admin' && $laporanKaryawan->user_id !== Auth::id()) abort(403);

        foreach($laporanKaryawan->images as $img) { 
            Storage::disk('public')->delete($img->image_path);
        }
        if($laporanKaryawan->signature_image) {
            Storage::disk('public')->delete($laporanKaryawan->signature_image);
        }
        
        $laporanKaryawan->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }
}