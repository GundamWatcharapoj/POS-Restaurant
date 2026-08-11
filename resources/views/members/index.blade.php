@extends('navbarlogout')

@section('title', 'สมาชิก | GreenTea')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>รายการสมาชิก</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('members.create') }}" class="btn btn-success">
                    ➕ เพิ่มสมาชิกใหม่
                </a>
                <a href="{{ route('orders.history') }}" class="btn btn-primary">
                    📄 ดูประวัติการซื้อขาย
                </a>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>ชื่อ</th>
                    <th>เบอร์โทร</th>
                    <th>อีเมล</th>
                    <th>ที่อยู่</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                    <tr>
                        <td>{{ $member->id }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->phone }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->address }}</td>
                        <td>
                            {{-- ปุ่มดูประวัติการซื้อของสมาชิกแต่ละคน --}}
                            <a href="{{ route('orders.history', ['member_id' => $member->id]) }}" class="btn btn-info btn-sm">
                                🔍 ประวัติการซื้อ
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection