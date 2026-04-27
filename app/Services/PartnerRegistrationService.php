<?php

namespace App\Services;

use App\Models\User;
use App\Models\Location;
use App\Models\PartnerProfile;
use Illuminate\Support\Facades\DB;

class PartnerRegistrationService
{
    /**
     * Xu ly dang ky doi tac: tao PartnerProfile + Location (co so chinh)
     */
    public function register(User $user, array $businessData, array $locationData): PartnerProfile
    {
        return DB::transaction(function () use ($user, $businessData, $locationData) {

            // 1. Tao ho so doi tac
            $partner = PartnerProfile::create([
                'user_id'              => $user->id,
                'business_name'        => $businessData['business_name'],
                'tax_code'             => $businessData['tax_code'] ?? null,
                'business_license_url' => $businessData['business_license_url'] ?? null,
                'commission_rate'      => 10.00,
                'status'               => 'PENDING',
            ]);

            // 2. Tao co so chinh (is_primary = true)
            Location::create([
                'partner_id'    => $partner->id,
                'name'          => $locationData['name'],
                'address'       => $locationData['address'],
                'ward'          => $locationData['ward'] ?? null,
                'district'      => $locationData['district'] ?? null,
                'city'          => $locationData['city'] ?? null,
                'contact_phone' => $locationData['contact_phone'] ?? $user->phone,
                'is_active'     => true,
                'is_primary'    => true,
            ]);

            return $partner;
        });
    }

    /**
     * Them co so phu cho doi tac da duoc duyet
     */
    public function addBranch(PartnerProfile $partner, array $locationData): Location
    {
        return Location::create([
            'partner_id'    => $partner->id,
            'name'          => $locationData['name'],
            'address'       => $locationData['address'],
            'ward'          => $locationData['ward'] ?? null,
            'district'      => $locationData['district'] ?? null,
            'city'          => $locationData['city'] ?? null,
            'contact_phone' => $locationData['contact_phone'] ?? null,
            'is_active'     => true,
            'is_primary'    => false,
        ]);
    }
}
