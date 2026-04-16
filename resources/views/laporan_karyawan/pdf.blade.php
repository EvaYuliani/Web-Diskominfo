<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Karyawan - {{ $laporanKaryawan->project_name }}</title>
    <style>
        @page { size: A4 portrait; margin: 1.5cm 2.5cm 2cm 2.5cm; }
        body { font-family: "Times New Roman", serif; font-size: 11pt; line-height: 1.3; color: #000; }
        
        header { text-align: center; padding-bottom: 10px; margin-bottom: 25px; border-bottom: 3px double #000; position: relative; }
        .logo-img-left { position: absolute; left: 0; top: 5px; width: 65px; height: auto; }
        .logo-img-right { position: absolute; right: 0; top: 5px; width: 65px; height: auto; }
        .header-text { margin-left: 70px; margin-right: 70px; }
        .header-text h2, .header-text h3 { margin: 0; font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .header-text p { margin: 2px 0; font-size: 10pt; }
        .judul-laporan { font-size: 12pt; font-weight: bold; margin-bottom: 20px; text-decoration: underline; text-align: center; }
        
        .info-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; } 
        .info-table td { vertical-align: top; padding: 2px 0; }
        .label-col { width: 220px; font-weight: bold; } 
        .sep-col { width: 10px; }
        
        .section-title { font-weight: bold; margin-top: 20px; margin-bottom: 8px; font-size: 11pt; }
        .sub-bab { font-weight: normal; margin-bottom: 5px; margin-top: 15px; font-size: 11pt; }
        
        /* text-indent 22px agar kalimat pertama menjorok sejajar dengan huruf D */
        .text-justify { text-align: justify; margin-bottom: 10px; text-indent: 22px; }
        
        /* TABEL DEFAULT */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11pt; table-layout: fixed; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px; vertical-align: top; text-align: left; word-wrap: break-word; overflow-wrap: break-word; }
        .data-table th { background-color: #f2f2f2; text-align: center; font-weight: bold; vertical-align: middle; }
        .text-center { text-align: center; }
        
        .img-container { text-align: center; margin-top: 10px; }
        .img-box { display: inline-block; width: 46%; margin: 5px; vertical-align: top; page-break-inside: avoid; }
        .img-box img { width: 100%; height: 220px; object-fit: cover; border: 1px solid #999; padding: 2px; }
        .img-caption { font-size: 10pt; font-style: italic; margin-top: 5px; }
        
        .ttd-wrapper { margin-top: 50px; width: 100%; page-break-inside: avoid; }
        .ttd-box { float: right; width: 45%; text-align: center; }
        .ttd-space { height: 80px; margin: 5px 0; display: flex; align-items: center; justify-content: center; }
        .ttd-img { height: 80px; width: auto; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    <header>
        <img src="{{ public_path('images/logo_padang.png') }}" class="logo-img-left">
        <div class="header-text">
            <h2>PEMERINTAH KOTA PADANG</h2>
            <h3>DINAS KOMUNIKASI DAN INFORMATIKA</h3>
            <p>Balaikota Lantai 3 Jl. By Pass Aie Pacah Padang, Kode Pos 25176</p>
            <p>Telp/Fax : (0751) 4640800 Email : diskominfo@padang.go.id</p>
        </div>
        <img src="{{ public_path('images/logo_diskominfo.png') }}" class="logo-img-right">
    </header>

    <div class="section-title"></div>
    <table class="info-table">
        <tr><td class="label-col">Pemohon</td><td class="sep-col">:</td><td>{{ $laporanKaryawan->opd_pengusul }}</td></tr>
        <tr><td class="label-col">Nama Layanan TI</td><td class="sep-col">:</td><td>{{ $laporanKaryawan->project_name }}</td></tr>
    </table>

    <div class="section-title">A. Deskripsi Singkat</div>
    <div class="text-justify">{{ $laporanKaryawan->description }}</div>
    <div class="text-justify">Dokumen ini berisi laporan kemajuan kegiatan pembuatan {{ $laporanKaryawan->project_name }} untuk penerapan di lingkungan Pemerintah Kota Padang.</div>

    <div class="section-title">B. Rencana dan Kegiatan</div>

    <div class="sub-bab">1. Rencana dan jadwal</div>
    <div style="margin-bottom: 5px; font-size: 11pt;">Tabel berikut menjelaskan aktifitas dan jadwal pelaksanaan proyek:</div>

    @php
        // 1. MENCARI BULAN YANG AKTIF
        $uniqueMonths = [];
        if(!empty($laporanKaryawan->table_jadwal)) {
            foreach($laporanKaryawan->table_jadwal as $row) {
                $b = $row['bulan'] ?? '-';
                if(!in_array($b, $uniqueMonths)) $uniqueMonths[] = $b;
            }
        }
        if(empty($uniqueMonths)) $uniqueMonths = ['-'];

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // 2. HITUNG TOTAL PROJECT TERSelesaikan
        $totals = [];
        foreach($uniqueMonths as $m) $totals[$m] = 0; 

        foreach($laporanKaryawan->table_jadwal ?? [] as $row) {
            $b = $row['bulan'] ?? '-';
            if (isset($totals[$b])) {
                $totals[$b] += (int)($row['jml_m1'] ?? 0);
                $totals[$b] += (int)($row['jml_m2'] ?? 0);
                $totals[$b] += (int)($row['jml_m3'] ?? 0);
                $totals[$b] += (int)($row['jml_m4'] ?? 0);
            }
        }

        // 3. KELOMPOKKAN DATA BERDASARKAN BULAN DAN "MINGGU YANG SAMA"
        $groupedData = [];
        $currentGroup = [];
        $currentSignature = null;
        $currentBulan = null;

        foreach($laporanKaryawan->table_jadwal ?? [] as $row) {
            $b = $row['bulan'] ?? '-';
            
            // Cek minggu mana saja yang memiliki isi pada baris ini
            $activeW = [];
            for($w=1; $w<=4; $w++) {
                if(!empty($row["jml_m$w"]) || !empty($row["ket_m$w"])) {
                    $activeW[] = $w;
                }
            }
            $signature = implode('-', $activeW);

            // Jika bulan sama dan minggunya juga sama, gabungkan
            if ($b === $currentBulan && $signature === $currentSignature) {
                $currentGroup[] = $row;
            } else {
                // Jika berbeda, simpan grup sebelumnya lalu buat grup baru
                if (!empty($currentGroup)) {
                    $groupedData[] = ['bulan' => $currentBulan, 'rows' => $currentGroup];
                }
                $currentBulan = $b;
                $currentSignature = $signature;
                $currentGroup = [$row];
            }
        }
        // Simpan grup terakhir
        if (!empty($currentGroup)) {
            $groupedData[] = ['bulan' => $currentBulan, 'rows' => $currentGroup];
        }
    @endphp

    <table class="data-table" style="text-align: center; margin-bottom: 5px;">
        <thead>
            <tr>
                <th rowspan="3" width="6%" style="background-color: #fff;">No</th>
                <th rowspan="3" width="28%" style="text-align: left; background-color: #fff;">Kegiatan</th>
                <th colspan="{{ count($uniqueMonths) * 4 }}" style="background-color: #fff;">Bulan</th>
            </tr>
            <tr>
                @foreach($uniqueMonths as $bulan)
                    @php
                        $bulanInt = (int)$bulan;
                        $displayBulan = isset($namaBulan[$bulanInt]) ? $namaBulan[$bulanInt] : $bulan;
                    @endphp
                    <th colspan="4" style="background-color: #fff; font-weight: normal;">{{ $displayBulan }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($uniqueMonths as $bulan)
                    <th style="background-color: #fff; font-weight: normal; font-size: 8.5pt; width: {{ 67 / (count($uniqueMonths) * 4) }}%;">Minggu<br>ke-1</th>
                    <th style="background-color: #fff; font-weight: normal; font-size: 8.5pt; width: {{ 67 / (count($uniqueMonths) * 4) }}%;">Minggu<br>ke-2</th>
                    <th style="background-color: #fff; font-weight: normal; font-size: 8.5pt; width: {{ 67 / (count($uniqueMonths) * 4) }}%;">Minggu<br>ke-3</th>
                    <th style="background-color: #fff; font-weight: normal; font-size: 8.5pt; width: {{ 67 / (count($uniqueMonths) * 4) }}%;">Minggu<br>ke-4</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $globalNo = 1; @endphp
            
            @forelse($groupedData as $group)
                @php
                    $bulan = $group['bulan'];
                    $rows = $group['rows'];
                    $rowspan = count($rows);

                    // Hitung total nilai per minggu khusus untuk kelompok ini
                    $sumW = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
                    $ketW = [1 => [], 2 => [], 3 => [], 4 => []];

                    foreach($rows as $r) {
                        for($w=1; $w<=4; $w++) {
                            $sumW[$w] += (int)($r["jml_m$w"] ?? 0);
                            if(!empty($r["ket_m$w"])) {
                                $ketW[$w][] = $r["ket_m$w"];
                            }
                        }
                    }
                @endphp

                @foreach($rows as $index => $row)
                    <tr>
                        {{-- Render Kolom No hanya di baris pertama dengan rowspan --}}
                        @if($index == 0)
                            <td class="text-center" style="vertical-align: middle; text-align: center;" rowspan="{{ $rowspan }}">{{ $globalNo++ }}.</td>
                        @endif
                        
                        <td style="text-align: left; vertical-align: top;">{{ $row['kegiatan'] ?? '-' }}</td>
                        
                        {{-- Render Kolom Minggu hanya di baris pertama tiap kelompok untuk efek Merge --}}
                        @if($index == 0)
                            @foreach($uniqueMonths as $m)
                                @if($m == $bulan)
                                    @for($w = 1; $w <= 4; $w++)
                                        @php
                                            $isEmpty = ($sumW[$w] == 0 && count($ketW[$w]) == 0);
                                        @endphp
                                        <td rowspan="{{ $rowspan }}" style="text-align: center; vertical-align: middle; font-size: 9pt; padding: 4px; {{ $isEmpty ? 'background-color: #e0dddd;' : '' }}">
                                            @if(!$isEmpty)
                                                @if($sumW[$w] > 0)
                                                    <strong style="display: block; padding-bottom: 2px;">{{ $sumW[$w] }} Dok</strong>
                                                @endif
                                                @if(count($ketW[$w]) > 0)
                                                    {{ implode(', ', array_unique($ketW[$w])) }}
                                                @endif
                                            @endif
                                        </td>
                                    @endfor
                                @else
                                    @for($w = 1; $w <= 4; $w++)
                                        <td rowspan="{{ $rowspan }}" style="background-color: #e0dddd;"></td>
                                    @endfor
                                @endif
                            @endforeach
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="{{ 2 + (count($uniqueMonths) * 4) }}" class="text-center">- Data tidak tersedia -</td></tr>
            @endforelse

            {{-- BARIS TOTAL PROJECT DISELESAIKAN --}}
            <tr>
                <td colspan="2" style="font-weight: bold; text-align: left; padding-left: 8px;">
                    Jumlah Project Terselesaikan
                </td>
                @foreach($uniqueMonths as $m)
                    <td style="background-color: #e0dddd;"></td>
                    <td style="background-color: #e0dddd;"></td>
                    <td style="background-color: #e0dddd;"></td>
                    <td style="text-align: center; font-weight: bold; font-size: 10pt; {{ $totals[$m] == 0 ? 'background-color: #e0dddd;' : '' }}">
                       {{ $totals[$m] > 0 ? $totals[$m] . ' Dok' : '' }}
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <div class="sub-bab" style="margin-top: 15px;">2. Aktivitas yang telah dilakukan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="95%">Aktivitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporanKaryawan->table_aktivitas ?? [] as $index => $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $row['aktivitas'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="2" class="text-center">- Data tidak tersedia -</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>

    <div class="section-title">C. Hasil yang Ingin Dicapai</div>
    <table class="data-table">
        <thead>
            <tr><th width="5%">No</th><th width="40%">Hasil yang dicapai</th><th width="20%">Tipe</th><th width="35%">Penyebaran</th></tr>
        </thead>
        <tbody>
            @forelse($laporanKaryawan->table_hasil ?? [] as $index => $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $row['hasil'] ?? '-' }}</td>
                <td>{{ $row['tipe'] ?? '-' }}</td>
                <td>{{ $row['penyebaran'] ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">- Data tidak tersedia -</td></tr>
            @endforelse
        </tbody>
    </table>

    @php
        $fotoDokumentasi = $laporanKaryawan->images->filter(function($img) { return $img->tipe == 'dokumentasi' || $img->tipe == null; });
        $fotoRealisasi = $laporanKaryawan->images->where('tipe', 'realisasi');
    @endphp

    <div class="section-title">D. Dokumentasi (Design)</div>
    @if($fotoDokumentasi->count() > 0)
        <div class="img-container">
            @foreach($fotoDokumentasi as $img)
                <div class="img-box">
                    <img src="{{ public_path('storage/' . $img->image_path) }}">
                    <div class="img-caption">{{ $img->caption ?: 'Dokumentasi Design' }}</div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center" style="font-style: italic; color: gray; margin-bottom: 20px;">- Tidak ada dokumentasi design -</p>
    @endif

    <div style="margin-top: 20px;"></div>

    <div class="section-title">E. Realisasi</div>
    @if($fotoRealisasi->count() > 0)
        <div class="img-container">
            @foreach($fotoRealisasi as $img)
                <div class="img-box">
                    <img src="{{ public_path('storage/' . $img->image_path) }}">
                    <div class="img-caption">{{ $img->caption ?: 'Dokumentasi Realisasi' }}</div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center" style="font-style: italic; color: gray;">- Tidak ada dokumentasi realisasi -</p>
    @endif

    <div class="section-title" style="margin-top: 30px;">F. Penutup</div>
    <div class="text-justify">{{ $laporanKaryawan->penutup ?? 'Demikianlah Laporan Pembuatan Layanan TI ini disusun untuk menjelaskan mengenai tujuan proyek, rencana dan realisasi pelaksanaan pekerjaan, hasil yang dicapai, serta status terakhir sistem yang dibangun.' }}</div>

    <div class="ttd-wrapper">
        <div class="ttd-box">
            <p>{{ $laporanKaryawan->location ?? 'Padang' }}, {{ \Carbon\Carbon::parse($laporanKaryawan->signature_date)->translatedFormat('d F Y') }}<br>{{ $laporanKaryawan->author_position ?? 'Penata Kelola Sistem' }}</p>
            <div class="ttd-space">
                @if($laporanKaryawan->signature_image && file_exists(public_path('storage/' . $laporanKaryawan->signature_image)))
                    <img src="{{ public_path('storage/' . $laporanKaryawan->signature_image) }}" class="ttd-img">
                @endif
            </div>
            <p style="text-decoration: underline; font-weight: bold; margin: 0;">{{ $laporanKaryawan->author_name }}</p>
            <p style="margin: 0;">NIP. {{ $laporanKaryawan->author_nip ?? '-' }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>