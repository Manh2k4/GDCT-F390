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
        Schema::table('quiz_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('quiz_submissions', 'total_questions')) {
                $table->integer('total_questions')->after('user_id')->nullable();
            }
            if (!Schema::hasColumn('quiz_submissions', 'correct_answers')) {
                $table->integer('correct_answers')->after('total_questions')->nullable();
            }
            if (!Schema::hasColumn('quiz_submissions', 'time_spent')) {
                $table->integer('time_spent')->after('score')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quiz_submissions', function (Blueprint $table) {
            //
        });
    }
};
