<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKaryawan extends Model
{
    use HasFactory;

    protected $table = 'laporan_karyawan';

    // PERBAIKAN: Definisikan fillable secara eksplisit agar tidak error MassAssignment
    protected $fillable = [
        'user_id',
        'opd_pengusul',
        'project_name',
        
        // --- TAMBAHAN KOLOM TOTAL DOKUMEN PER MINGGU ---
        'total_m1',
        'total_m2',
        'total_m3',
        'total_m4',
        
        'description',
        'table_hasil',
        'table_jadwal',
        'table_aktivitas',
        'penutup',
        'location',
        'signature_date',
        'author_name',
        'author_position',
        'author_nip',
        'signature_image',
        'status',
        'revision_notes'
    ];

    protected $casts = [
        'table_hasil'     => 'array',
        'table_jadwal'    => 'array',
        'table_aktivitas' => 'array',
        'signature_date'  => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(LaporanKaryawanImage::class, 'laporan_id');
    }
}