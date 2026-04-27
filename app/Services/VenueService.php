<?php

namespace App\Services;

use App\Models\Service; // Đây là Model Service (đại diện cho sân/dịch vụ)
use Illuminate\Support\Facades\DB;

class VenueService
{
    /**
     * Tìm kiếm sân theo bộ lọc nâng cao
     */
    public function search(array $filters)
    {
        $query = Service::query()->with(['location', 'reviews']);

        if (!empty($filters['q'])) {
            $query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (!empty($filters['city'])) {
            $query->whereHas('location', function ($q) use ($filters) {
                $q->where('city', $filters['city']);
            });
        }

        if (!empty($filters['category'])) {
            $query->whereIn('category', (array)$filters['category']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('base_price_per_hour', '<=', $filters['max_price']);
        }

        return $query->paginate(12);
    }

    /**
     * Lấy các sân gần vị trí user
     */
    public function getNearbyVenues($lat, $lng, $radius = 10)
    {
        // Logic tính khoảng cách SQL (Haversine formula) hoặc đơn giản theo city
        return Service::with(['location'])->limit(4)->get();
    }
}
