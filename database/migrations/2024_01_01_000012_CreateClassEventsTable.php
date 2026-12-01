<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_events', function (Blueprint $table) {
            $table->id();

            // Relasi ke class_sessions (jenis kelas)
            $table->foreignId('class_session_id')
                  ->constrained('class_sessions')
                  ->onDelete('cascade');

            // Tanggal pelaksanaan kelas
            $table->date('class_date');

            // Sesi (1–3)
            $table->unsignedTinyInteger('sesi');

            $table->timestamps();

            // Tidak boleh ada event duplikat
            $table->unique(
                ['class_session_id', 'class_date', 'sesi'],
                'unique_class_event'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_events');
    }
};