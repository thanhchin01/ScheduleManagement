<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $stats = [
            'today_revenue' => 12, // Lượt đặt hôm nay
            'new_orders_month' => 450, // Lượt đặt tháng này
            'total_customers' => 1240,
            'new_debt_month' => 5 // Yêu cầu duyệt mới
        ];

        $categoriesStats = collect([
            (object)['name' => 'Bóng đá', 'products_count' => 45],
            (object)['name' => 'Cầu lông', 'products_count' => 25],
            (object)['name' => 'Tennis', 'products_count' => 10],
            (object)['name' => 'Bóng rổ', 'products_count' => 5]
        ]);

        $labels = ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'];
        $revenueData = [120, 150, 100, 180, 210, 350, 400];

        return view('admin.layouts.category.index', compact('stats', 'categoriesStats', 'labels', 'revenueData'));
    }

    public function store(Request $request) { return back()->with('success', 'Đã thêm loại hình mới'); }
}
