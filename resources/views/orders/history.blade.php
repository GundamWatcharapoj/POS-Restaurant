@extends('navbarlogout')

@section('title', 'ประวัติการสั่งซื้อ')

@section('content')
    <div class="container py-3">
        <h3 class="mb-3">📜 ประวัติการสั่งซื้อ</h3>

        {{-- เลือกสมาชิก --}}
        <form method="GET" action="{{ route('orders.history') }}" class="mb-3">
            <label>กรองตามสมาชิก:</label>
            <select name="member_id" class="form-select w-auto d-inline-block">
                <option value="">-- ทั้งหมด --</option>
                @foreach(\App\Models\Member::all() as $member)
                    <option value="{{ $member->id }}" @if(request('member_id') == $member->id) selected @endif>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-primary">กรอง</button>
        </form>

        @if($orders->isEmpty())
            <p>ยังไม่มีการสั่งซื้อ</p>
        @else
            @foreach($orders as $order)
                <div class="card mb-3">
                    <div class="card-header">
                        <strong>Order ID: {{ $order->id }}</strong> |
                        สมาชิก: {{ $order->member ? $order->member->name : 'ลูกค้าทั่วไป' }} |
                        วันที่: {{ $order->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>สินค้า</th>
                                    <th>ราคา/หน่วย</th>
                                    <th>จำนวน</th>
                                    <th>รวม</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->order_items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>฿{{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>฿{{ number_format($item->price * $item->qty, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">รวมทั้งหมด</td>
                                    <td class="fw-bold text-success">฿{{ number_format($order->total, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">เงินลูกค้าให้</td>
                                    <td>฿{{ number_format($order->paid, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">เงินทอน</td>
                                    <td>฿{{ number_format($order->change, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection