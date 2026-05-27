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
        // categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // lessons table
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title');
            $table->text('summary')->nullable(); // Nội dung trọng tâm
            $table->longText('content_text')->nullable(); // Dùng CKEditor
            $table->integer('order_index')->default(0);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // media_assets table
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('file_type'); // PDF, VIDEO, PPT...
            $table->string('file_url');
            $table->string('file_size')->nullable();
            $table->integer('duration')->nullable(); // Cho video/audio
            $table->timestamps();
        });

        // lesson_media (Pivot)
        Schema::create('lesson_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->foreignId('media_asset_id')->constrained('media_assets')->onDelete('cascade');
            $table->integer('priority')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
