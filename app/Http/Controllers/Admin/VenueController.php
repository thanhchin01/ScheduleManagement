<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class VenueController extends Controller
{
    public function index()
    {
        // Danh mục loại hình mẫu
        $categories = collect([
            (object)['id' => 1, 'name' => 'Bóng đá'],
            (object)['id' => 2, 'name' => 'Cầu lông'],
            (object)['id' => 3, 'name' => 'Tennis']
        ]);

        // Danh sách cơ sở sân mẫu
        $items = collect([
            (object)[
                'id' => 1,
                'name' => 'Sân bóng cỏ nhân tạo Đại học Y',
                'category' => (object)['name' => 'Bóng đá'],
                'category_id' => 1,
                'price' => 350000, // Giá cơ bản/giờ
                'brand' => 'Đại học Y Hà Nội', // Chủ sân
                'stock' => 6, // Số lượng sân nhỏ
                'model' => 'Quận Đống Đa', // Vị trí
                'warranty_months' => 'Wifi, Gửi xe miễn phí', // Tiện ích
                'image' => null,
                'description' => 'Sân chất lượng cao, đèn chiếu sáng hiện đại.'
            ],
            (object)[
                'id' => 2,
                'name' => 'Trung tâm Cầu lông Sky',
                'category' => (object)['name' => 'Cầu lông'],
                'category_id' => 2,
                'price' => 120000,
                'brand' => 'Sky Sports Group',
                'stock' => 10,
                'model' => 'Quận Thanh Xuân',
                'warranty_months' => 'Có thảm lót, máy lạnh',
                'image' => null,
                'description' => 'Phòng tập chuyên nghiệp, trần cao thoáng.'
            ]
        ]);

        $products = new LengthAwarePaginator($items, $items->count(), 10);
        $products->withPath(route('admin.venues.index'));

        return view('admin.layouts.venue.index', compact('products', 'categories'));
    }

    public function store(Request $request) { return back()->with('success', 'Đã thêm cơ sở mới'); }
    public function update(Request $request, $id) { return back()->with('success', 'Đã cập nhật thông tin cơ sở'); }
    public function destroy($id) { return back()->with('success', 'Đã xóa cơ sở'); }
}
