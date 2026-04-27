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
        Schema::create('slot_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // Thuộc dịch vụ nào
            $table->date('override_date'); // Ngày cụ thể áp dụng ghi đè (Ví dụ: Tết nguyên đán)
            $table->time('start_time')->nullable(); // Giờ bắt đầu (Null = áp dụng cả ngày)
            $table->time('end_time')->nullable(); // Giờ kết thúc
            $table->decimal('price_modifier', 3, 2)->default(1.00); // Giá thay đổi riêng cho ngày này
            $table->boolean('is_closed')->default(false); // TRUE = Đóng cửa/Khóa sân vào ngày này
            $table->string('reason')->nullable(); // Lý do ghi đè (Nghỉ lễ, bảo trì...)
            $table->timestamps();

            $table->unique(['service_id', 'override_date', 'start_time'], 'uq_override_service_date_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slot_overrides');
    }
};
