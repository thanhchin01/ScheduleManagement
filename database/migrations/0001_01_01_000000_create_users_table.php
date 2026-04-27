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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name'); // Họ tên đầy đủ của người dùng
            $table->string('email')->unique(); // Email dùng để đăng nhập
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // Mật khẩu đã mã hóa
            $table->string('phone', 20)->unique()->nullable(); // Số điện thoại (để liên lạc/OTP)
            $table->text('avatar_url')->nullable(); // Đường dẫn ảnh đại diện
            $table->integer('loyalty_points')->default(0); // Điểm tích lũy khi sử dụng dịch vụ
            $table->boolean('is_active')->default(true); // Trạng thái tài khoản (đang hoạt động/khóa)
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
