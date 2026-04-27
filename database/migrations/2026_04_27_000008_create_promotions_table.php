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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->nullable()->constrained('partner_profiles')->cascadeOnDelete(); // Null = mã toàn sàn, có ID = mã của đối tác
            $table->string('code', 50)->unique(); // Mã code giảm giá (Ví dụ: GIAM20)
            $table->text('description')->nullable(); // Mô tả chương trình khuyến mãi
            $table->decimal('discount_percent', 5, 2)->default(0); // % giảm giá
            $table->decimal('max_discount_amount', 12, 2)->nullable(); // Số tiền giảm tối đa
            $table->decimal('min_order_value', 12, 2)->default(0); // Giá trị đơn hàng tối thiểu để áp dụng
            $table->dateTime('start_date'); // Ngày bắt đầu khuyến mãi
            $table->dateTime('end_date'); // Ngày kết thúc khuyến mãi
            $table->integer('usage_limit')->default(0); // Giới hạn lượt dùng (0 = không giới hạn)
            $table->integer('used_count')->default(0); // Số lần đã sử dụng
            $table->timestamps();

            $table->index(['start_date', 'end_date'], 'idx_promotions_dates');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
