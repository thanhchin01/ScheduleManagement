<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Dữ liệu mẫu chuẩn hệ thống Booking
        $totalRevenue = 150000000; // Tổng doanh thu sàn thu hộ
        $newOrdersCount = 85;      // Lượt đặt sân mới
        $newCustomersCount = 32;   // Người dùng mới
        $lowStockProductsCount = 5; // Số cơ sở đang chờ duyệt
        
        // Danh sách lượt đặt gần đây
        $latestOrders = collect([
            (object)[
                'order_code' => 'BK-1001',
                'customer' => (object)['name' => 'Nguyễn Văn A'],
                'shipping_name' => 'Nguyễn Văn A',
                'shipping_phone' => '0987654321',
                'venue_name' => 'Sân bóng Đại học Y',
                'field_name' => 'Sân 5 - Số 1',
                'grand_total' => 350000,
                'created_at' => now()->subMinutes(15),
                'status' => 'confirmed',
                'payment_method' => 'transfer',
                'items' => collect([
                    (object)['product' => (object)['name' => 'Sân 5 - Số 1']]
                ]),
                'payment_status' => 'paid'
            ],
            (object)[
                'order_code' => 'BK-1002',
                'customer' => (object)['name' => 'Trần Thị B'],
                'shipping_name' => 'Trần Thị B',
                'shipping_phone' => '0912345678',
                'venue_name' => 'Sân Tennis Mỹ Đình',
                'field_name' => 'Sân A2',
                'grand_total' => 500000,
                'created_at' => now()->subHours(2),
                'status' => 'pending',
                'payment_method' => 'cash',
                'items' => collect([
                    (object)['product' => (object)['name' => 'Sân A2']]
                ]),
                'payment_status' => 'unpaid'
            ]
        ]);

        return view('admin.layouts.dashboard.index', compact(
            'totalRevenue', 
            'newOrdersCount', 
            'newCustomersCount', 
            'lowStockProductsCount', 
            'latestOrders'
        ));
    }
}
