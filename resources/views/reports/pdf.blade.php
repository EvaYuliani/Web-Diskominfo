<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Programmer - {{ $report->project_name }}</title>
    <style>
        /* Margin standar untuk semua kertas sesuai permintaan */
        @page {
            margin: 1.5cm 2.5cm 2cm 2.5cm;
        }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #000;
        }

        /* [HEADER] */
        header {
            width: 100%;
            border-bottom: 3px double #000; 
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .logo-col { width: 12%; text-align: center; vertical-align: top; }
        .logo-img { width: 65px; height: auto; margin-top: 5px; }
        .text-col { width: 76%; text-align: center; vertical-align: middle; }
        .kop-text {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt; 
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2; 
            display: block;
        }

        /* [INFO UMUM] */
        .table-info { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11pt; }
        .table-info td { padding: 2px 0; vertical-align: top; line-height: 1.3; }
        .label-col { width: 22%; font-weight: bold; }
        .sep-col { width: 2%; text-align: center; }

        /* [SECTIONS] */
        .section-header {
            font-size: 12pt; font-weight: bold; text-transform: uppercase;
            margin-top: 20px; margin-bottom: 10px;
        }
        .sub-section { margin-bottom: 12px; }
        .sub-label { font-weight: normal; display: block; margin-bottom: 3px; margin-left: 25px; }
        .text-content { margin-left: 45px; text-align: justify; }
        .text-paragraph { margin-bottom: 5px; }

        /* [TABEL PROGRESS] */
        .table-progress { 
            width: 100%; border-collapse: collapse; font-size: 10pt; margin-top: 5px; margin-bottom: 20px;
        }
        .table-progress th, .table-progress td { 
            border: 1px solid #000; padding: 6px; vertical-align: top;
            word-wrap: break-word; overflow-wrap: break-word;
        }
        .table-progress tr { page-break-inside: avoid; }
        .table-progress th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        .col-center { text-align: center; }

        /* [DOKUMENTASI FOTO] */
        .gallery-container { text-align: center; margin-top: 10px; }
        .img-box { display: inline-block; width: 45%; margin: 5px; vertical-align: top; border: 1px solid #ccc; padding: 5px; page-break-inside: avoid; }
        .img-box img { width: 100%; height: 200px; display: block; object-fit: cover; }
        .img-caption { font-size: 9pt; font-style: italic; margin-top: 5px; color: #333; }

        /* [TANDA TANGAN] */
        .signature-section { margin-top: 50px; width: 100%; page-break-inside: avoid; }
        .sig-content { width: 40%; text-align: center; vertical-align: top; } 
        .sig-space { width: 60%; }
        .sig-img { height: 70px; margin: 5px auto; display: block; }
        .sig-name { font-weight: bold; text-decoration: underline; margin-top: 5px; }
    </style>
</head>
<body>

    {{-- ======================================================= --}}
    {{-- BAGIAN 1: PORTRAIT (KOP SURAT & RINGKASAN PROJECT)      --}}
    {{-- ======================================================= --}}
    @if($part == 1)
        <header>
            <table class="header-table">
                <tr>
                    <td class="logo-col">
                        <?php $pathLogo1 = public_path('images/logo_padang.png'); ?>
                        @if(file_exists($pathLogo1)) <img src="{{ $pathLogo1 }}" class="logo-img"> @endif
                    </td>
                    <td class="text-col">
                        <span class="kop-text">
                            LAPORAN KEMAJUAN PEMBANGUNAN/PENGEMBANGAN<br>
                            APLIKASI BIDANG E-GOVERNMENT DINAS KOMUNIKASI<br>
                            DAN INFORMATIKA KOTA PADANG
                        </span>
                    </td>
                    <td class="logo-col">
                        <?php $pathLogo2 = public_path('images/logo_diskominfo.png'); ?>
                        @if(file_exists($pathLogo2)) <img src="{{ $pathLogo2 }}" class="logo-img"> @endif
                    </td>
                </tr>
            </table>
        </header>

        <table class="table-info">
            <tr><td class="label-col">Nama Project</td><td class="sep-col">:</td><td>{{ $report->project_name }}</td></tr>
            <tr><td class="label-col">OPD Pengusul</td><td class="sep-col">:</td><td>{{ $report->opd_pengusul }}</td></tr>
            <tr><td class="label-col">Penyusun</td><td class="sep-col">:</td><td>{{ $report->author_name }}</td></tr>
            <tr><td class="label-col">Awal Pengerjaan</td><td class="sep-col">:</td><td>{{ \Carbon\Carbon::parse($report->start_date)->isoFormat('D MMMM Y') }}</td></tr>
            <tr><td class="label-col">Periode</td><td class="sep-col">:</td><td>{{ $report->periode }}</td></tr>
        </table>

        <div class="section-header">1. Ringkasan Project</div>
        
        <div class="sub-section">
            <span class="sub-label">a. Deskripsi Project</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->description) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>
        
        <div class="sub-section">
            <span class="sub-label">b. Tujuan Pembangunan</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->objectives) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>
        
        <div class="sub-section">
            <span class="sub-label">c. Manfaat Project</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->benefits) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>
        
        <div class="sub-section">
            <span class="sub-label">d. Status Umum</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->status_summary) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>
    @endif


    {{-- ======================================================= --}}
    {{-- BAGIAN 2: LANDSCAPE (KHUSUS TABEL)                      --}}
    {{-- ======================================================= --}}
    @if($part == 2)
        <div class="section-header" style="margin-top: 0;">2. Rincian Kemajuan</div>
        <table class="table-progress">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th>Kegiatan</th>
                    <th width="12%">Timeline</th>
                    <th width="12%">Status</th>
                    <th width="8%">%</th>
                    <th width="14%">Target</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report->progress_table ?? [] as $row)
                <tr>
                    <td class="col-center">{{ $loop->iteration }}</td>
                    <td>{{ $row['kegiatan'] ?? '-' }}</td>
                    <td class="col-center">{{ $row['timeline'] ?? '-' }}</td>
                    <td class="col-center">{{ $row['status'] ?? '-' }}</td>
                    <td class="col-center">{{ $row['persentase'] ?? '0' }}%</td>
                    <td class="col-center">{{ $row['tgl_harapan'] ?? '-' }}</td>
                    <td>{{ $row['catatan'] ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="col-center">- Belum ada data -</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif


    {{-- ======================================================= --}}
    {{-- BAGIAN 3: PORTRAIT (DOKUMENTASI, KESIMPULAN & TTD)      --}}
    {{-- ======================================================= --}}
    @if($part == 3)
        <div class="section-header" style="margin-top: 0;">3. Dokumentasi Sistem</div>
        <div class="gallery-container">
            @forelse($report->images as $img)
                <div class="img-box">
                    <?php $fullPath = public_path('storage/' . $img->image_path); ?>
                    @if(file_exists($fullPath))
                        <img src="{{ $fullPath }}">
                    @else
                        <div style="height: 200px; background: #eee; line-height: 200px;">Foto Tidak Ditemukan</div>
                    @endif
                    <div class="img-caption">{{ $img->caption ?: 'Dokumentasi' }}</div>
                </div>
            @empty
                <p style="font-style: italic; color: #777; margin-top: 20px;">- Belum ada dokumentasi -</p>
            @endforelse
        </div>

        <div class="section-header" style="margin-top: 30px;">4. Penutup</div>
        
        <div class="sub-section">
            <span class="sub-label">a. Kesimpulan</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->conclusion) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>
        
        <div class="sub-section">
            <span class="sub-label">b. Tindak Lanjut</span>
            <div class="text-content">
                @foreach(explode(PHP_EOL, $report->next_steps) as $paragraph)
                    @if(trim($paragraph)) <div class="text-paragraph">{{ $paragraph }}</div> @endif
                @endforeach
            </div>
        </div>

        <div class="signature-section">
            <table style="width: 100%; border: none;">
                <tr>
                    <td class="sig-content">
                        <p>
                            {{ $report->location }}, {{ \Carbon\Carbon::parse($report->signature_date)->isoFormat('D MMMM Y') }}<br>
                            Mengetahui/Menyusun,
                        </p>
                        
                        <?php $sigPath = public_path('storage/' . $report->signature_image); ?>
                        @if($report->signature_image && file_exists($sigPath))
                            <img src="{{ $sigPath }}" class="sig-img">
                        @else
                            <br><br><br><br>
                        @endif

                        <div class="sig-name">{{ $report->author_name }}</div>
                        <div class="sig-job">{{ $report->author_position }}</div>
                    </td>
                    <td class="sig-space"></td>
                </tr>
            </table>
        </div>
    @endif

</body>
</html>