<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('title')->unique();
            $table->string('type', 30)->index(); // video | digital_reading
            $table->string('genre', 100)->index();
            $table->string('category', 80)->nullable(); // anime | drama
            $table->string('duration', 40)->nullable();
            $table->string('resolution', 30)->nullable();
            $table->string('reading_type', 40)->nullable(); // manga | light_novel
            $table->unsignedInteger('total_pages')->nullable();
            $table->unsignedInteger('volume')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
