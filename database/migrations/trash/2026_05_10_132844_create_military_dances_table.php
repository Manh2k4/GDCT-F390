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
        Schema::create('military_dances', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tên điệu vũ
            $table->string('video_path')->nullable(); // File video hướng dẫn
            $table->text('notes')->nullable(); // Lưu ý động tác
            $table->integer('order_index')->default(0); // Thứ tự (1-5)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('military_dances');
    }
};
