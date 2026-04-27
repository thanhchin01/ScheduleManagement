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
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete(); // Khiếu nại liên quan đến đơn đặt nào
            $table->foreignId('raised_by')->constrained('users')->cascadeOnDelete(); // Khách hàng tạo khiếu nại
            $table->foreignId('against_partner')->constrained('partner_profiles')->cascadeOnDelete(); // Khiếu nại nhắm vào đối tác nào
            $table->string('category', 30); // Phân loại: QUALITY, CANCELLATION, OVERCHARGE, NO_SHOW, OTHER
            $table->text('description'); // Chi tiết nội dung khiếu nại
            $table->json('evidence_urls')->nullable(); // Link ảnh/video bằng chứng (JSON)
            $table->string('status', 20)->default('OPEN'); // Trạng thái: OPEN, INVESTIGATING, RESOLVED, CLOSED
            $table->text('resolution')->nullable(); // Nội dung giải quyết từ Admin
            $table->foreignId('resolved_by')->nullable()->constrained('admins')->nullOnDelete(); // Admin nào xử lý vụ này
            $table->timestamp('resolved_at')->nullable(); // Thời điểm kết thúc tranh chấp
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};
