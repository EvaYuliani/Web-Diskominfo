<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('laporan_karyawan', function (Blueprint $table) {
            $table->text('revision_notes')->nullable()->after('status');
        });

        DB::statement("ALTER TABLE laporan_karyawan MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'draft'");
    }

    public function down()
    {
        Schema::table('laporan_karyawan', function (Blueprint $table) {
            $table->dropColumn('revision_notes');
        });
    }
};