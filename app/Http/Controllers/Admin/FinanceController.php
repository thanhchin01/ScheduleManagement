<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        // Dữ liệu mẫu danh sách yêu cầu rút tiền
        $items = collect([
            (object)[
                'id' => 1,
                'name' => 'Công ty TNHH Thể thao Việt',
                'phone' => '0243123456',
                'address' => 'Số 1 Đống Đa, Hà Nội',
                'relative_name' => 'Kế toán Minh',
                'debtBalance' => (object)['balance_amount' => 12500000]
            ],
            (object)[
                'id' => 2,
                'name' => 'Chủ sân Nguyễn Hoàng',
                'phone' => '0905556667',
                'address' => 'P. Bến Nghé, Quận 1, HCM',
                'relative_name' => null,
                'debtBalance' => (object)['balance_amount' => 4200000]
            ]
        ]);

        $debtors = new LengthAwarePaginator($items, $items->count(), 10);
        $debtors->withPath(route('admin.withdrawals.index'));

        // Xử lý logic chọn đối tác chi tiết (dummy)
        $selectedId = $request->get('selected_id');
        $selectedCustomer = $selectedId ? $items->firstWhere('id', $selectedId) : null;
        
        $history = collect([
            (object)[
                'type' => 'purchase',
                'invoice_code' => 'BK-9901',
                'amount' => 45000,
                'description' => 'Hoa hồng 10% đơn đặt BK-9901',
                'occurred_at' => now()->subDays(1)
            ],
            (object)[
                'type' => 'payment',
                'amount' => 2000000,
                'description' => 'Đối tác thực hiện rút tiền qua ngân hàng',
                'occurred_at' => now()->subDays(2)
            ]
        ]);

        return view('admin.layouts.finance.index', compact('debtors', 'selectedCustomer', 'history'));
    }

    public function pay(Request $request)
    {
        return back()->with('success', 'Xác nhận thanh toán cho đối tác thành công');
    }
}
