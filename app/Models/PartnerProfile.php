<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class PartnerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'tax_code',
        'business_license_url',
        'commission_rate',
        'balance',
        'status',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * User sở hữu hồ sơ đối tác này
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin đã duyệt hồ sơ
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    /**
     * Tất cả chi nhánh/cơ sở kinh doanh
     */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'partner_id');
    }

    /**
     * Tất cả dịch vụ (thông qua locations)
     */
    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(Service::class, Location::class, 'partner_id', 'location_id');
    }

    /**
     * Các mã khuyến mãi đối tác tạo
     */
    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'partner_id');
    }

    /**
     * Lịch sử chi trả
     */
    public function payouts(): HasMany
    {
        return $this->hasMany(PartnerPayout::class, 'partner_id');
    }

    /**
     * Các tranh chấp liên quan
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'against_partner');
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === 'ACTIVE';
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }
}
