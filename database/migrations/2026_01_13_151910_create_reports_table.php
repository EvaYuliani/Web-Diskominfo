<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('project_name')->nullable();
            $table->string('opd_pengusul')->nullable();
            $table->date('start_date')->nullable();
            $table->string('periode')->nullable(); 

            $table->text('description')->nullable();    
            $table->text('objectives')->nullable();    
            $table->text('benefits')->nullable();       
            $table->text('status_summary')->nullable();

            $table->json('progress_table')->nullable(); 

            $table->text('conclusion')->nullable(); 
            $table->text('next_steps')->nullable();    

            $table->string('location')->nullable();        
            $table->date('signature_date')->nullable(); 
            $table->string('author_name')->nullable();    
            $table->string('author_position')->nullable(); 
            $table->string('signature_image')->nullable(); 

            $table->enum('status', ['draft', 'submitted'])->default('draft');

            $table->timestamps();
        });

        Schema::create('report_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->onDelete('cascade');
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_images');
        Schema::dropIfExists('reports');
    }
};


