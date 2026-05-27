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
        Schema::create('submission_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('quiz_submissions')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('questions');
            $table->foreignId('selected_option_id')->constrained('question_options');
            $table->boolean('is_right'); // Lưu luôn trạng thái đúng/sai lúc nộp để làm báo cáo nhanh
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_details');
    }
};
