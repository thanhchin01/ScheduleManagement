<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'phone',
        'avatar_url',
        'address',
        'ward',
        'district',
        'city',
        'latitude',
        'longitude',
        'loyalty_points',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'loyalty_points' => 'integer',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * Hồ sơ đối tác (1 User có thể có 1 Partner Profile)
     */
    public function partnerProfile(): HasOne
    {
        return $this->hasOne(PartnerProfile::class);
    }

    /**
     * Tất cả đơn đặt chỗ của user
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Tất cả đánh giá của user
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Các khiếu nại user đã tạo
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'raised_by');
    }

    /**
     * Thông báo của user
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Lịch sử sử dụng mã khuyến mãi
     */
    public function usedPromotions(): HasMany
    {
        return $this->hasMany(UserPromotion::class);
    }

    /**
     * Các bài đăng tìm người chơi của user
     */
    public function matchPosts(): HasMany
    {
        return $this->hasMany(MatchPost::class);
    }

    /**
     * Các bài đăng mà user đã tham gia
     */
    public function matchParticipations(): HasMany
    {
        return $this->hasMany(MatchParticipant::class);
    }

    /**
     * Các phòng chat mà user tham gia
     */
    public function chatRooms(): BelongsToMany
    {
        return $this->belongsToMany(ChatRoom::class, 'chat_room_members')
                    ->withPivot('last_read_at')
                    ->withTimestamps();
    }

    /**
     * Tin nhắn đã gửi
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // ─── Helpers ─────────────────────────────────────────

    /**
     * Kiểm tra user có phải là đối tác đang hoạt động không
     */
    public function isActivePartner(): bool
    {
        return $this->partnerProfile?->status === 'ACTIVE';
    }
}
