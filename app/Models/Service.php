<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'name',
        'category',
        'sub_type',
        'description',
        'base_price_per_hour',
        'image_urls',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price_per_hour' => 'decimal:2',
            'image_urls' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * Cơ sở chứa dịch vụ này
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Các khung giờ lặp lại hàng tuần
     */
    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    /**
     * Các ngày ghi đè (nghỉ lễ, bảo trì)
     */
    public function slotOverrides(): HasMany
    {
        return $this->hasMany(SlotOverride::class);
    }

    /**
     * Tất cả booking cho dịch vụ này
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Tất cả đánh giá cho dịch vụ này
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Các bài đăng tìm người chơi tại sân này
     */
    public function matchPosts(): HasMany
    {
        return $this->hasMany(MatchPost::class);
    }

    // ─── Helpers ─────────────────────────────────────────

    /**
     * Diem danh gia trung binh
     */
    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round($avg, 1) : null;
    }

    /**
     * Lay doi tac so huu (qua location)
     */
    public function getPartnerAttribute(): ?PartnerProfile
    {
        return $this->location?->partner;
    }

    /**
     * Mon nay co can sub_type khong?
     */
    public function requiresSubType(): bool
    {
        return in_array($this->category, ['SOCCER', 'BILLIARDS']);
    }

    /**
     * Nhan hien thi cua sub_type
     */
    public function getSubTypeLabelAttribute(): ?string
    {
        return match ($this->sub_type) {
            '5v5'    => 'San 5 nguoi',
            '7v7'    => 'San 7 nguoi',
            '11v11'  => 'San 11 nguoi',
            'pocket' => 'Ban lo',
            'carom'  => 'Ban phang',
            default  => null,
        };
    }

    /**
     * Lay cac sub_type hop le cho 1 category
     */
    public static function getSubTypesFor(string $category): array
    {
        return match ($category) {
            'SOCCER'    => ['5v5' => 'San 5 nguoi', '7v7' => 'San 7 nguoi', '11v11' => 'San 11 nguoi'],
            'BILLIARDS' => ['pocket' => 'Ban lo', 'carom' => 'Ban phang'],
            default     => [],
        };
    }

    /**
     * Danh sach tat ca category duoc ho tro
     */
    public static function getAllCategories(): array
    {
        return [
            'SOCCER'       => 'Bong da',
            'BADMINTON'    => 'Cau long',
            'VOLLEYBALL'   => 'Bong chuyen',
            'PICKLEBALL'   => 'Pickleball',
            'TABLE_TENNIS' => 'Bong ban',
            'BILLIARDS'    => 'Bi-da',
            'STUDIO'       => 'Studio',
        ];
    }
}
