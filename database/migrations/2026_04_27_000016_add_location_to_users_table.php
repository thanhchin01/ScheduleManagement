<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bổ sung thông tin địa chỉ và tọa độ GPS cho người dùng
     * để hỗ trợ tính năng gợi ý sân gần nhất.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('avatar_url'); // Địa chỉ chi tiết (số nhà, tên đường)
            $table->string('ward', 100)->nullable()->after('address');  // Phường/Xã
            $table->string('district', 100)->nullable()->after('ward'); // Quận/Huyện
            $table->string('city', 100)->nullable()->after('district'); // Thành phố/Tỉnh
            $table->decimal('latitude', 10, 8)->nullable()->after('city');  // Vĩ độ GPS (để tính khoảng cách)
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude'); // Kinh độ GPS

            // Index tổng hợp để tăng tốc tìm kiếm theo thành phố/quận
            $table->index(['city', 'district'], 'idx_users_location');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_location');
            $table->dropColumn(['address', 'ward', 'district', 'city', 'latitude', 'longitude']);
        });
    }
};
