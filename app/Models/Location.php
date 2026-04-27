<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'name',
        'address',
        'ward',
        'district',
        'city',
        'latitude',
        'longitude',
        'contact_phone',
        'is_active',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'is_active' => 'boolean',
            'is_primary' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * Đối tác sở hữu cơ sở này
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'partner_id');
    }

    /**
     * Tất cả dịch vụ tại cơ sở
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Tiện ích của cơ sở (Many-to-Many)
     */
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'location_amenities');
    }

    /**
     * Danh sách đồ ăn/nước uống do cơ sở cung cấp
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ─── Scopes ──────────────────────────────────────────

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    public function scopeBranch($query)
    {
        return $query->where('is_primary', false);
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isPrimary(): bool
    {
        return $this->is_primary;
    }

    /**
     * Lay dia chi day du
     */
    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->ward, $this->district, $this->city])
            ->filter()
            ->implode(', ');
    }
}
