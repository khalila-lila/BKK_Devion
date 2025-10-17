<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            
            // Relationships
            $table->foreignId('user_id')->constrained('users'); // Company yang buat job
            $table->foreignId('major_id')->constrained('majors'); // 1 jurusan saja
            
            // Job details
            $table->string('title');
            $table->text('description');
            $table->string('address'); // Recomendasi: pakai 'address' 
            $table->enum('job_type', ['PKL', 'Kerja']);
            
            // Dates
            $table->date('start_date');
            $table->date('end_date');
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('major_id');
            $table->index('job_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};