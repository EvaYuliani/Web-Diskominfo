<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKaryawanImage extends Model
{
    use HasFactory;

    protected $table = 'laporan_karyawan_images';
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(LaporanKaryawan::class, 'laporan_id');
    }
}