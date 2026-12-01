<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('npm', 50);
            $table->string('name');
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            $table->text('message');
            $table->enum('status', ['pending', 'resolved'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            
            $table->index('npm');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('complaints');
    }
};