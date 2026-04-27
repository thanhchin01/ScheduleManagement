<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ChatRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'match_post_id',
        'name',
    ];

    // ─── Relationships ───────────────────────────────────

    /**
     * Bài đăng tìm người liên kết (nếu type = MATCH)
     */
    public function matchPost(): BelongsTo
    {
        return $this->belongsTo(MatchPost::class);
    }

    /**
     * Danh sách thành viên trong phòng (qua pivot)
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'chat_room_members')
                    ->withPivot('last_read_at')
                    ->withTimestamps();
    }

    /**
     * Tất cả tin nhắn trong phòng
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Tin nhắn cuối cùng
     */
    public function lastMessage(): HasMany
    {
        return $this->hasMany(Message::class)->latestOfMany();
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isIndividual(): bool
    {
        return $this->type === 'INDIVIDUAL';
    }

    public function isMatchRoom(): bool
    {
        return $this->type === 'MATCH';
    }
}
