<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function history(Request $request)
    {
        $memberId = $request->query('member_id');

        // ดึงคำสั่งซื้อของสมาชิก
        $orders = \App\Models\Order::where('member_id', $memberId)
            ->with('order_items.product') // ถ้ามี relation
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.history', compact('orders', 'memberId'));
    }

    public function report(Request $request)
    {
        // ✅ รับ filter (day, month, year) จาก query string
        $filter = $request->query('filter', 'month');

        // ✅ ดึงข้อมูล Order พร้อม relation order_items และ member
        $query = Order::with('order_items', 'member');

        // ✅ กรองตามช่วงเวลา
        switch ($filter) {
            case 'day':
                $query->whereDate('created_at', Carbon::today());
                break;

            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year);
                break;

            case 'year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }

        // ✅ ดึงข้อมูลทั้งหมดตาม filter
        $orders = $query->orderBy('created_at', 'desc')->get();

        // ✅ ยอดขายรวม
        $totalSales = $orders->sum('total');

        // ✅ 5 สินค้าขายดี (เปลี่ยนชื่อคอลัมน์ตามฐานข้อมูลจริง เช่น amount หรือ qty)
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.name as product_name',
                DB::raw('SUM(order_items.qty) as total_quantity') // 👈 แก้ชื่อคอลัมน์ตรงนี้
            )
            ->groupBy('products.name')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        // ✅ ส่งข้อมูลไปหน้า view
        return view('orders.report', compact('orders', 'totalSales', 'topProducts', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->all(); // หรือ $request->json()->all() ถ้าใช้ JSON
        \Log::info('ORDER DATA:', $data);

        // สร้าง Order
        $order = \App\Models\Order::create([
            'member_id' => $data['member_id'],
            'total' => $data['total'],
            'paid' => $data['paid'],
            'change' => $data['change'],
        ]);

        // สร้าง OrderItems
        foreach ($data['products'] as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'qty' => $item['qty'],
                'price' => $item['price'],
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id
        ]);
    }

}
