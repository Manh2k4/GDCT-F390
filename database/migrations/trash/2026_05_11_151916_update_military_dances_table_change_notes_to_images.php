<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Kiểm tra nếu cột 'notes' vẫn còn tồn tại thì mới đổi tên
        if (Schema::hasColumn('military_dances', 'notes')) {
            Schema::table('military_dances', function (Blueprint $table) {
                $table->renameColumn('notes', 'slider_images');
            });
        }

        // 2. QUAN TRỌNG: Làm sạch dữ liệu cũ. 
        // Vì dữ liệu cũ là Text không phải JSON nên MySQL sẽ báo lỗi.
        // Chúng ta đưa tất cả về null để có thể chuyển sang kiểu JSON.
        DB::table('military_dances')->update(['slider_images' => null]);

        // 3. Bây giờ mới đổi kiểu dữ liệu sang JSON
        Schema::table('military_dances', function (Blueprint $table) {
            $table->json('slider_images')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('military_dances', function (Blueprint $table) {
            $table->renameColumn('slider_images', 'notes');
        });

        Schema::table('military_dances', function (Blueprint $table) {
            $table->text('notes')->nullable()->change();
        });
    }
};
