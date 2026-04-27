<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlotOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'override_date',
        'start_time',
        'end_time',
        'price_modifier',
        'is_closed',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'override_date' => 'date',
            'price_modifier' => 'decimal:2',
            'is_closed' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
