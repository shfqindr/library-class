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
        Schema::table('certificate_settings', function (Blueprint $table) {

            // Nomor sertifikat
            $table->decimal('number_top', 5, 2)
                ->default(1.50)
                ->after('template_path');

            $table->decimal('number_right', 5, 2)
                ->default(2.00)
                ->after('number_top');

            $table->integer('number_font_size')
                ->default(12)
                ->after('number_right');

            // Nama mahasiswa
            $table->decimal('name_top', 5, 2)
                ->default(10.50)
                ->after('number_font_size');

            $table->decimal('name_left', 5, 2)
                ->default(14.85)
                ->after('name_top');

            $table->integer('name_font_size')
                ->default(34)
                ->after('name_left');

            // Deskripsi
            $table->decimal('description_top', 5, 2)
                ->default(12.50)
                ->after('name_font_size');

            $table->decimal('description_left', 5, 2)
                ->default(14.85)
                ->after('description_top');

            $table->decimal('description_width', 5, 2)
                ->default(80.00)
                ->after('description_left');

            $table->integer('description_font_size')
                ->default(14)
                ->after('description_width');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificate_settings', function (Blueprint $table) {

            $table->dropColumn([
                'number_top',
                'number_right',
                'number_font_size',

                'name_top',
                'name_left',
                'name_font_size',

                'description_top',
                'description_left',
                'description_width',
                'description_font_size',
            ]);
        });
    }
};