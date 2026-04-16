<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // --- HEADER ---
            $table->string('opd_pengusul')->nullable(); 
            $table->string('project_name')->nullable();
            
            // --- TAMBAHAN KOLOM TOTAL DOKUMEN PER MINGGU ---
            $table->string('total_m1')->nullable(); // Total Minggu 1
            $table->string('total_m2')->nullable(); // Total Minggu 2
            $table->string('total_m3')->nullable(); // Total Minggu 3
            $table->string('total_m4')->nullable(); // Total Minggu 4
            
            // REVISI 1: Pastikan kolom Deskripsi Singkat ada dan bertipe Text
            $table->text('description')->nullable();    

            // --- TABEL (JSON) ---
            $table->json('table_hasil')->nullable();     
            $table->json('table_jadwal')->nullable();    // JSON ini nanti menyimpan {kegiatan, bulan, minggu[]}
            $table->json('table_aktivitas')->nullable(); 

            // --- PENUTUP & TTD ---
            // REVISI 4: Tambahkan Kolom Penutup Khusus
            $table->text('penutup')->nullable();         

            $table->string('location')->nullable();       
            $table->date('signature_date')->nullable();   
            $table->string('author_name')->nullable();    
            $table->string('author_position')->nullable(); 
            $table->string('author_nip')->nullable();      
            $table->string('signature_image')->nullable(); 

            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->timestamps();
        });

        Schema::create('laporan_karyawan_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporan_karyawan')->onDelete('cascade');
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_karyawan_images');
        Schema::dropIfExists('laporan_karyawan');
    }
};