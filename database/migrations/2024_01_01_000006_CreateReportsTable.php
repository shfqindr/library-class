<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->integer('total_registrants')->default(0);
            $table->integer('total_passed')->default(0);
            $table->integer('total_failed')->default(0);
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            
            $table->unique(['faculty_id', 'month', 'year'], 'unique_faculty_month_year');
            $table->index(['year', 'month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};