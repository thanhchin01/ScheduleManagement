<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'booking_id',
        'title',
        'description',
        'play_date',
        'start_time',
        'end_time',
        'skill_level',
        'max_players',
        'current_players',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'play_date' => 'date',
            'max_players' => 'integer',
            'current_players' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * User tạo bài đăng
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Sân dự kiến chơi
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Đơn đặt sân đã ghép kèm (nếu có)
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Danh sách người tham gia
     */
    public function participants(): HasMany
    {
        return $this->hasMany(MatchParticipant::class);
    }

    /**
     * Những người đã được duyệt (JOINED)
     */
    public function joinedParticipants(): HasMany
    {
        return $this->hasMany(MatchParticipant::class)->where('status', 'JOINED');
    }

    /**
     * Phòng chat của bài đăng này
     */
    public function chatRoom(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ChatRoom::class, 'match_post_id');
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isOpen(): bool
    {
        return $this->status === 'OPEN';
    }

    public function isFull(): bool
    {
        return $this->status === 'FULL' || $this->current_players >= $this->max_players;
    }

    /**
     * Số chỗ còn trống
     */
    public function getSlotsRemainingAttribute(): int
    {
        return max(0, $this->max_players - $this->current_players);
    }
}
