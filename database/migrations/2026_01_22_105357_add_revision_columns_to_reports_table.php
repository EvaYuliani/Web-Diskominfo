<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('reports', function (Blueprint $table) {

            $table->text('revision_notes')->nullable()->after('status');
            
        
            \DB::statement("ALTER TABLE reports MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'draft'");
        });
    }

    public function down()
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('revision_notes');
        });
    }
};