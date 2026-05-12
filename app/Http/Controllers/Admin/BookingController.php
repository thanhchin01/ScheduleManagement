<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BookingController extends Controller
{
    public function index()
    {
        $items = collect([
            (object)[
                'id' => 1,
                'order_code' => 'BK-9921',
                'customer' => (object)['name' => 'Lê Minh Tâm'],
                'shipping_phone' => '0912111222',
                'created_at' => now()->subHours(1),
                'grand_total' => 450000,
                'payment_status' => 'paid',
                'payment_method' => 'Chuyển khoản',
                'status' => 'confirmed'
            ],
            (object)[
                'id' => 2,
                'order_code' => 'BK-9922',
                'customer' => (object)['name' => 'Phạm Hoàng Nam'],
                'shipping_phone' => '0944555666',
                'created_at' => now()->subHours(5),
                'grand_total' => 280000,
                'payment_status' => 'unpaid',
                'payment_method' => 'Thanh toán tại sân',
                'status' => 'pending'
            ]
        ]);

        $orders = new LengthAwarePaginator($items, $items->count(), 10);
        $orders->withPath(route('admin.orders.index'));

        return view('admin.layouts.booking.index', compact('orders'));
    }
}
