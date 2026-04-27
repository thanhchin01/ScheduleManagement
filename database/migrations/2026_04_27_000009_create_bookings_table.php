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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique(); // Mã đặt chỗ (Ví dụ: BKG-ABCD123) để khách check-in
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Khách hàng nào đặt
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // Đặt dịch vụ nào
            $table->foreignId('promo_id')->nullable()->constrained('promotions')->nullOnDelete(); // Mã giảm giá áp dụng (nếu có)

            $table->date('booking_date'); // Ngày sử dụng dịch vụ
            $table->time('start_time'); // Giờ bắt đầu
            $table->time('end_time'); // Giờ kết thúc

            $table->decimal('base_price', 12, 2); // Giá gốc tại thời điểm đặt
            $table->decimal('discount_amount', 12, 2)->default(0.00); // Số tiền được giảm
            $table->decimal('final_price', 12, 2); // Số tiền cuối cùng khách phải trả

            $table->string('status', 20)->default('PENDING'); // Trạng thái đơn: PENDING, CONFIRMED, COMPLETED, CANCELLED
            $table->string('payment_status', 20)->default('UNPAID'); // Trạng thái thanh toán: UNPAID, DEPOSIT_PAID, FULLY_PAID, REFUNDED

            $table->text('cancellation_reason')->nullable(); // Lý do hủy đơn (nếu có)
            $table->timestamps();

            // Indexes cho truy vấn phổ biến
            $table->index(['booking_date', 'start_time'], 'idx_bookings_date');
            $table->index(['user_id', 'status'], 'idx_bookings_user');
            $table->index(['service_id', 'booking_date'], 'idx_bookings_service');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
