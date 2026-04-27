<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────

    /**
     * Các đối tác đã được admin này duyệt
     */
    public function approvedPartners(): HasMany
    {
        return $this->hasMany(PartnerProfile::class, 'approved_by');
    }

    /**
     * Các tranh chấp do admin này xử lý
     */
    public function resolvedDisputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'resolved_by');
    }

    /**
     * Các lần chi trả do admin này xử lý
     */
    public function processedPayouts(): HasMany
    {
        return $this->hasMany(PartnerPayout::class, 'processed_by');
    }

    // ─── Helpers ─────────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->role === 'SUPER_ADMIN';
    }
}
