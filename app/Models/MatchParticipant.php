<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_post_id',
        'user_id',
        'status',
        'note',
    ];

    // ─── Relationships ───────────────────────────────────

    /**
     * Bài đăng tương ứng
     */
    public function matchPost(): BelongsTo
    {
        return $this->belongsTo(MatchPost::class);
    }

    /**
     * User muốn tham gia
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }

    public function isJoined(): bool
    {
        return $this->status === 'JOINED';
    }
}
