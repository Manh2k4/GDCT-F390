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
        // units table
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('unit_name');
            $table->foreignId('parent_id')->nullable()->constrained('units')->onDelete('cascade');
            $table->integer('level')->default(1); // 1: Tiểu đoàn, 2: Đại đội...
            $table->timestamps();
        });

        // roles table
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('role_name'); // ADMIN, OFFICER, SOLDIER
            $table->json('permissions')->nullable();
            $table->timestamps();
        });

        // users table (Thay thế mặc định)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('full_name');
            $table->string('military_id')->unique()->nullable();
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('role_id')->constrained('roles');
            $table->enum('status', ['ACTIVE', 'LOCKED'])->default('ACTIVE');
            $table->timestamp('last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
