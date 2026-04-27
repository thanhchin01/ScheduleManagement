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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique(); // Tên đăng nhập của quản trị viên
            $table->string('email')->unique(); // Email quản trị
            $table->string('password'); // Mật khẩu đã mã hóa
            $table->string('full_name')->nullable(); // Họ tên quản trị viên
            $table->string('role', 20)->default('MODERATOR'); // Quyền: SUPER_ADMIN, MODERATOR, SUPPORT
            $table->boolean('is_active')->default(true); // Trạng thái hoạt động
            $table->timestamp('last_login')->nullable(); // Thời điểm đăng nhập cuối cùng
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
