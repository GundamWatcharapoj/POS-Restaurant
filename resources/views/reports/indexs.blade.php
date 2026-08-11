@extends('navbarlogout')

@section('title', 'รายงานยอดขาย | GreenTea')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3 text-success">📊 รายงานยอดขาย ({{ ucfirst($filter) }})</h3>

        {{-- Filter --}}
        <div class="mb-3">
            <a href="{{ route('reports.index', ['filter' => 'day']) }}" class="btn btn-outline-primary">วันนี้</a>
            <a href="{{ route('reports.index', ['filter' => 'month']) }}" class="btn btn-outline-primary">เดือนนี้</a>
            <a href="{{ route('reports.index', ['filter' => 'year']) }}" class="btn btn-outline-primary">ปีนี้</a>
        </div>

        {{-- ยอดขายรวม --}}
        <div class="mb-3">
            <h5>ยอดขายรวม: <span class="text-success">฿{{ number_format($totalSales, 2) }}</span></h5>
        </div>

        {{-- รายการ Orders --}}
        <div class="mb-4">
            <h5>ประวัติการขาย</h5>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>สมาชิก</th>
                        <th>รายการสินค้า</th>
                        <th>รวม</th>
                        <th>วันที่</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->member?->name ?? 'ลูกค้าทั่วไป' }}</td>
                            <td>
                                <ul>
                                    @foreach ($order->order_items as $item)
                                        <li>{{ $item->name }} x{{ $item->qty }} = ฿{{ number_format($item->price * $item->qty, 2) }}
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>฿{{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- สินค้าขายดี --}}
        <div>
            <h5>สินค้าขายดี (Top 10)</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>สินค้า</th>
                        <th>จำนวนขายรวม</th>
                        <th>ยอดรวม</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topProducts as $prod)
                        <tr>
                            <td>{{ $prod->name }}</td>
                            <td>{{ $prod->total_qty }}</td>
                            <td>฿{{ number_format($prod->total_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection