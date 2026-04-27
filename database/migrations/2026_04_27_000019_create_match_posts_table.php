<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bài đăng tìm người chơi cùng (Matchmaking).
     * User đăng bài khi thiếu người để ghép đội vãng lai.
     */
    public function up(): void
    {
        Schema::create('match_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();     // Người tạo bài đăng
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // Sân dự kiến chơi
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete(); // Gắn với booking nếu đã đặt trước
            $table->string('title');                           // Tiêu đề bài đăng (Ví dụ: Tìm 2 cầu thủ đá sân 5)
            $table->text('description')->nullable();           // Mô tả thêm (yêu cầu kỹ năng, vị trí...)
            $table->date('play_date');                         // Ngày dự kiến thi đấu
            $table->time('start_time');                        // Giờ bắt đầu
            $table->time('end_time');                          // Giờ kết thúc
            $table->string('skill_level', 20)->default('ANY'); // Cấp độ yêu cầu: ANY, BEGINNER, INTERMEDIATE, ADVANCED
            $table->integer('max_players');                    // Tổng số người cần (tính cả người tạo)
            $table->integer('current_players')->default(1);    // Số người hiện tại (mặc định là 1 - người tạo)
            $table->string('status', 20)->default('OPEN');     // Trạng thái: OPEN, FULL, CANCELLED, EXPIRED
            $table->timestamps();

            $table->index(['play_date', 'status'], 'idx_match_posts_date_status');
            $table->index(['service_id', 'play_date'], 'idx_match_posts_service');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_posts');
    }
};
