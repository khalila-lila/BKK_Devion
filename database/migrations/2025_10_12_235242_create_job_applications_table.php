<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nis');
            $table->string('email');
            $table->string('no_hp');
            $table->foreignId('major_id')->nullable()->constrained('majors'); // 1 jurusan saja
            $table->string('cv');
            $table->string('sertifikat')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_applications');
    }
};
