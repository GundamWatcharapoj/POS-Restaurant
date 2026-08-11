@extends('navbarlogout')

@section('title', 'รายงานยอดขาย | GreenTea')

@section('content')
    <div class="container py-4">
        <h3 class="fw-bold text-success mb-3">📊 รายงานยอดขาย ({{ ucfirst($filter) }})</h3>

        <div class="mb-4">
            <h5>💰 ยอดขายรวม: {{ number_format($totalSales, 2) }} บาท</h5>
        </div>

        <div class="mb-4">
            <h5>🔥 5 สินค้าขายดี</h5>
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>สินค้า</th>
                        <th>จำนวนขายรวม</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->total_quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h5>🧾 รายการคำสั่งซื้อทั้งหมด</h5>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>รหัสคำสั่งซื้อ</th>
                    <th>สมาชิก</th>
                    <th>วันที่</th>
                    <th>ยอดรวม (บาท)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->member->name ?? '-' }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>{{ number_format($order->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection