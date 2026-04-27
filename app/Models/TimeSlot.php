<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'day_of_week',
        'start_time',
        'end_time',
        'price_modifier',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'price_modifier' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // ─── Helpers ─────────────────────────────────────────

    /**
     * Tính giá thực tế = base_price * price_modifier
     */
    public function getActualPriceAttribute(): float
    {
        return (float) $this->service->base_price_per_hour * (float) $this->price_modifier;
    }

    /**
     * Tên ngày trong tuần (tiếng Việt)
     */
    public function getDayNameAttribute(): string
    {
        $days = ['Chủ Nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
        return $days[$this->day_of_week] ?? '';
    }
}
