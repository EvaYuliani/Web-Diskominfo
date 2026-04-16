<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use setasign\Fpdi\Fpdi; // WAJIB DITAMBAHKAN UNTUK PENGGABUNGAN PDF

class ReportController extends Controller
{
    /**
     * Menampilkan halaman rekapitulasi kinerja user (Admin Only).
     */
    public function recap()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        // Ambil user yang memiliki minimal 1 laporan (baik draft/submitted)
        $users = User::whereHas('reports')
            ->withCount([
                'reports as total_projects',
                'reports as completed_projects' => function ($query) {
                    $query->where('status', 'submitted');
                },
                'reports as revision_projects' => function ($query) {
                    $query->where('status', 'needs_revision');
                },
                'reports as draft_projects' => function ($query) {
                    $query->where('status', 'draft');
                }
            ])
            ->orderByDesc('total_projects')
            ->paginate(10);

        return view('reports.recap', compact('users'));
    }

    /**
     * Menampilkan daftar laporan dengan Filter (Admin/User & Waktu).
     */
    public function index(Request $request)
    {
        $query = Report::with('user')->latest();

        // --- 1. Filter Role (Admin/User) ---
        if (Auth::user()->role === 'admin') {
            if ($request->filter === 'me') {
                $query->where('user_id', Auth::id());
            } else {
                $query->whereIn('status', ['submitted', 'needs_revision']);
            }
        } else {
            $query->where('user_id', Auth::id());
        }

        // --- 2. Filter Waktu Spesifik (Baru) ---
        if ($request->filled('filter_type')) {
            switch ($request->filter_type) {
                case 'day':
                    if ($request->filled('search_date')) {
                        $query->whereDate('created_at', $request->search_date);
                    }
                    break;
                    
                case 'month':
                    if ($request->filled('search_month')) {
                        $parts = explode('-', $request->search_month);
                        if (count($parts) == 2) {
                            $query->whereYear('created_at', $parts[0])
                                ->whereMonth('created_at', $parts[1]);
                        }
                    }
                    break;
                    
                case 'year':
                    if ($request->filled('search_year')) {
                        $query->whereYear('created_at', $request->search_year);
                    }
                    break;
            }
        }

        $reports = $query->paginate(9)->withQueryString();
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $isDraft = $request->input('action') === 'draft';

        $rules = [
            'project_name'    => $isDraft ? 'nullable' : 'required|string|max:255',
            'opd_pengusul'    => $isDraft ? 'nullable' : 'required|string|max:255',
            'start_date'      => $isDraft ? 'nullable|date' : 'required|date',
            'periode'         => $isDraft ? 'nullable' : 'required|string|max:100',
            
            'description'     => $isDraft ? 'nullable' : 'required|string',
            'objectives'      => $isDraft ? 'nullable' : 'required|string',
            'benefits'        => $isDraft ? 'nullable' : 'required|string',
            'status_summary'  => $isDraft ? 'nullable' : 'required|string',
            
            'conclusion'      => $isDraft ? 'nullable' : 'required|string',
            'next_steps'      => $isDraft ? 'nullable' : 'required|string',
            
            'location'        => $isDraft ? 'nullable' : 'required|string|max:100',
            'signature_date'  => $isDraft ? 'nullable|date' : 'required|date',
            'author_name'     => $isDraft ? 'nullable' : 'required|string|max:255',
            'author_position' => $isDraft ? 'nullable' : 'required|string|max:255',
            
            'images.*'        => 'nullable|image|mimes:jpeg,png,jpg|max:10048', 
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        $messages = [
            'project_name.required'    => 'Nama Project wajib diisi.',
            'opd_pengusul.required'    => 'OPD Pengusul wajib diisi.',
            'start_date.required'      => 'Tanggal awal pengerjaan wajib diisi.',
            'start_date.date'          => 'Format tanggal tidak valid.',
            'periode.required'         => 'Periode laporan wajib diisi.',
            'description.required'     => 'Deskripsi project tidak boleh kosong.',
            'objectives.required'      => 'Tujuan pembangunan wajib dijelaskan.',
            'benefits.required'        => 'Manfaat project wajib dijelaskan.',
            'status_summary.required'  => 'Status project secara umum wajib diisi.',
            'conclusion.required'      => 'Kesimpulan wajib diisi.',
            'next_steps.required'      => 'Tindak lanjut (Next Steps) wajib diisi.',
            'location.required'        => 'Lokasi penanda tangan wajib diisi.',
            'signature_date.required'  => 'Tanggal tanda tangan wajib diisi.',
            'author_name.required'     => 'Nama lengkap penanda tangan wajib diisi.',
            'author_position.required' => 'Jabatan penanda tangan wajib diisi.',
            'images.*.image'           => 'File dokumentasi harus berupa gambar.',
            'images.*.max'             => 'Ukuran foto terlalu besar (Maksimal 10MB).',
            'signature_image.image'    => 'File tanda tangan harus berupa gambar.',
            'signature_image.max'      => 'Ukuran tanda tangan maksimal 5MB.',
        ];

        $data = $request->validate($rules, $messages);

        $data['user_id'] = Auth::id();
        $data['progress_table'] = $request->input('progress', []); 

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

        $report = Report::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('reports', 'public');
                ReportImage::create([
                    'report_id' => $report->id,
                    'image_path' => $path,
                    'caption' => $request->captions[$index] ?? '',
                ]);
            }
        }

        return redirect()->route('reports.index')->with('success', $message);
    }

    public function edit(Report $report)
    {
        if (Auth::id() !== $report->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengedit laporan ini.');
        }

        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        if (Auth::id() !== $report->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $isDraftAction = $request->input('action') === 'draft'; 

        $rules = [
            'project_name'    => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'opd_pengusul'    => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'start_date'      => $isDraftAction ? 'nullable|date' : 'required|date',
            'periode'         => $isDraftAction ? 'nullable' : 'required|string|max:100',
            'description'     => $isDraftAction ? 'nullable' : 'required|string',
            'objectives'      => $isDraftAction ? 'nullable' : 'required|string',
            'benefits'        => $isDraftAction ? 'nullable' : 'required|string',
            'status_summary'  => $isDraftAction ? 'nullable' : 'required|string',
            'conclusion'      => $isDraftAction ? 'nullable' : 'required|string',
            'next_steps'      => $isDraftAction ? 'nullable' : 'required|string',
            'location'        => $isDraftAction ? 'nullable' : 'required|string|max:100',
            'signature_date'  => $isDraftAction ? 'nullable|date' : 'required|date',
            'author_name'     => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'author_position' => $isDraftAction ? 'nullable' : 'required|string|max:255',
            'images.*'        => 'nullable|image|mimes:jpeg,png,jpg|max:10048',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        $data = $request->validate($rules);
        
        $data['progress_table'] = $request->input('progress', []);

        if ($isDraftAction) {
            $data['status'] = 'draft';
            $message = 'Laporan disimpan sebagai Draft.';
        } else {
            $data['status'] = 'submitted';
            $data['revision_notes'] = null;
            $message = 'Laporan berhasil diperbarui dan dikirim.';
        }

        if ($request->hasFile('signature_image')) {
            if ($report->signature_image) {
                Storage::disk('public')->delete($report->signature_image);
            }
            $data['signature_image'] = $request->file('signature_image')->store('signatures', 'public');
        }

        $report->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('reports', 'public');
                ReportImage::create([
                    'report_id' => $report->id,
                    'image_path' => $path,
                    'caption' => $request->captions[$index] ?? '',
                ]);
            }
        }

        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = ReportImage::find($imageId);
                if ($img && $img->report_id == $report->id) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }
        }

        return redirect()->route('reports.index')->with('success', $message);
    }

    public function requestRevision(Request $request, Report $report)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat meminta revisi.');
        }

        $request->validate([
            'revision_notes' => 'required|string|max:1000',
        ]);

        $report->update([
            'status' => 'needs_revision',
            'revision_notes' => $request->revision_notes,
        ]);

        return back()->with('success', 'Permintaan revisi berhasil dikirim ke pengguna.');
    }

    public function cancelRevision(Report $report)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($report->status !== 'needs_revision') {
            return back()->with('error', 'Laporan ini tidak dalam status revisi.');
        }

        $report->update([
            'status' => 'submitted',
            'revision_notes' => null, 
        ]);

        return back()->with('success', 'Status revisi dibatalkan. Laporan kembali berstatus Final.');
    }

    public function submit(Report $report)
    {
        if (Auth::id() !== $report->user_id) abort(403);
        
        $report->update([
            'status' => 'submitted',
            'revision_notes' => null
        ]);
        
        return back()->with('success', 'Laporan berhasil di-upload ke Admin!');
    }

    public function downloadPdf(Report $report)
    {
        $pdf1 = Pdf::loadView('reports.pdf', ['report' => $report, 'part' => 1])
                    ->setPaper('a4', 'portrait');
        $path1 = storage_path('app/temp_part1_' . $report->id . '.pdf');
        file_put_contents($path1, $pdf1->output());

        $pdf2 = Pdf::loadView('reports.pdf', ['report' => $report, 'part' => 2])
                    ->setPaper('a4', 'landscape');
        $path2 = storage_path('app/temp_part2_' . $report->id . '.pdf');
        file_put_contents($path2, $pdf2->output());

        $pdf3 = Pdf::loadView('reports.pdf', ['report' => $report, 'part' => 3])
                    ->setPaper('a4', 'portrait');
        $path3 = storage_path('app/temp_part3_' . $report->id . '.pdf');
        file_put_contents($path3, $pdf3->output());

        $fpdi = new Fpdi();
        $files = [$path1, $path2, $path3];

        foreach ($files as $file) {
            $pageCount = $fpdi->setSourceFile($file);
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($templateId);
                
                $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $fpdi->useTemplate($templateId);
            }
            unlink($file);
        }

        return response(
            $fpdi->Output('S', 'Laporan-Programmer-' . $report->project_name . '.pdf'),
            200
        )->header('Content-Type', 'application/pdf');
    }

    public function destroy(Report $report)
    {
        if (Auth::user()->role !== 'admin' && $report->user_id !== Auth::id()) {
            abort(403);
        }

        foreach($report->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        if($report->signature_image) {
            Storage::disk('public')->delete($report->signature_image);
        }
        
        $report->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    }
}