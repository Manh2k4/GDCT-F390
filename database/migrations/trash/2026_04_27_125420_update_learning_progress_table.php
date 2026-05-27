<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_progress', function (Blueprint $table) {

            // Xóa cột cũ
            $table->dropColumn(['status', 'progress_percent']);

            // Thêm cột mới
            $table->boolean('is_completed')->default(false)->after('lesson_id');
            $table->json('completed_parts')->nullable()->after('is_completed');
            $table->timestamp('last_viewed_at')->nullable()->after('completed_parts');
        });
    }

    public function down(): void
    {
        Schema::table('learning_progress', function (Blueprint $table) {

            // Xóa cột mới
            $table->dropColumn(['is_completed', 'completed_parts', 'last_viewed_at']);

            // Thêm lại cột cũ
            $table->enum('status', ['NOT_STARTED', 'IN_PROGRESS', 'COMPLETED'])
                ->default('NOT_STARTED');

            $table->integer('progress_percent')->default(0);
        });
    }
};
