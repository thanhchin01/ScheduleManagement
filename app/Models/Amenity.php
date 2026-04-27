<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Amenity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon_class',
    ];

    // ─── Relationships ───────────────────────────────────

    /**
     * Các cơ sở có tiện ích này
     */
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_amenities');
    }
}
