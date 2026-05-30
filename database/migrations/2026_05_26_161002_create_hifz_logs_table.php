<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hifz_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->integer('surah_number');
            $table->string('surah_name');
            $table->string('status')->default('in_progress');
            $table->integer('ayat_from')->nullable();
            $table->integer('ayat_to')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('last_revised_at')->nullable();
            $table->integer('revision_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hifz_logs');
    }
};