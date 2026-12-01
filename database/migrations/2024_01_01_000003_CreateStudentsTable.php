<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('npm', 50)->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            $table->string('program_studi')->nullable();
            $table->date('registration_date');
            $table->string('file_tugas_url')->nullable(); // Link file tugas PDF
            $table->string('link_jurnal')->nullable();    // Link jurnal
            $table->boolean('absensi')->default(false);   // Checkbox absensi
            $table->boolean('acc')->default(false);       // Checkbox ACC
            $table->text('keterangan')->nullable();       // Keterangan admin
            $table->boolean('is_submitted')->default(false); // Sudah disubmit ke scores?
            $table->timestamps();
            
            $table->index('npm');
            $table->index('is_submitted');
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};