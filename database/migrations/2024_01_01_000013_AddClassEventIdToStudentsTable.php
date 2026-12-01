<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {

            $table->foreignId('class_event_id')
                  ->after('faculty_id')
                  ->constrained('class_events')
                  ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {

            $table->dropForeign(['class_event_id']);
            $table->dropColumn('class_event_id');

        });
    }
};