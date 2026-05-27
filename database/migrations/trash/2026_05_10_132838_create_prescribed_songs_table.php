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
        Schema::create('prescribed_songs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tên bài hát
            $table->string('audio_path')->nullable(); // File mp3
            $table->string('image_path')->nullable(); // Hình ảnh bản nhạc
            $table->text('lyrics')->nullable(); // Lời bài hát
            $table->integer('order_index')->default(0); // Thứ tự (1-15)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescribed_songs');
    }
};
