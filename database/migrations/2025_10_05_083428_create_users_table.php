<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['student', 'company'])->default('student');
            
            // Student fields
            $table->string('nis')->nullable();
            $table->string('name')->nullable();
            $table->foreignId('major_id')->nullable()->constrained('majors'); // 1 jurusan saja
            $table->year('year_entry')->nullable();
            $table->year('year_released')->nullable();
            
            // Company fields
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_logo')->nullable();
            $table->string('business_field')->nullable();
            $table->text('address')->nullable();
            $table->string('telephone')->nullable();
            
            // Authentication (WAJIB untuk kedua role)
            $table->string('password');
            $table->rememberToken();
            
            // Timestamps (otomatis dari Laravel)
            $table->timestamps();

            // Indexes untuk optimasi performa
            $table->index('nis');
            $table->index('email');
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};