<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'code',
        'description',
        'discount_percent',
        'max_discount_amount',
        'min_order_value',
        'start_date',
        'end_date',
        'usage_limit',
        'used_count',
    ];

    protected function casts(): array
    {
        return [
            'discount_percent' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'min_order_value' => 'decimal:2',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * Đối tác tạo mã (null = hệ thống)
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'partner_id');
    }

    /**
     * Các booking đã sử dụng mã này
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'promo_id');
    }

    /**
     * Lịch sử user sử dụng mã
     */
    public function userUsages(): HasMany
    {
        return $this->hasMany(UserPromotion::class, 'promo_id');
    }

    // ─── Helpers ─────────────────────────────────────────

    /**
     * Kiểm tra mã còn hiệu lực không
     */
    public function isValid(): bool
    {
        $now = now();
        $withinDates = $now->between($this->start_date, $this->end_date);
        $withinLimit = $this->usage_limit === 0 || $this->used_count < $this->usage_limit;

        return $withinDates && $withinLimit;
    }

    /**
     * Mã do hệ thống (Admin) tạo hay do đối tác
     */
    public function isSystemPromo(): bool
    {
        return $this->partner_id === null;
    }
}
