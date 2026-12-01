<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('npm', 50);
            $table->enum('status', ['lulus', 'tidak_lulus']);
            $table->text('notes')->nullable();
            $table->string('certificate_number', 100)->nullable();
            $table->boolean('is_downloaded')->default(false);
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamps();
            
            $table->index('npm');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('scores');
    }
};