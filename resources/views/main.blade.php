@extends('navbarlogout')

@section('title', 'Main | GreenTea')

@section('content')
    <div class="container text-center mt-5">
        <h2>ยินดีต้อนรับ {{ $user->name }} ที่มาทำงาน</h2>
        <h2 class="mb-4">ระบบสั่งอาหาร GreenTea | Main</h2>

        <div class="d-flex justify-content-center gap-4 flex-wrap">
            {{-- ปุ่ม เพิ่มสินค้า --}}
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg px-5 py-4 shadow"
                style="font-size: 1.5rem; text-decoration: none;">
                ➕ เพิ่มสินค้า
            </a>

            {{-- ปุ่ม สั่งอาหาร --}}
            <a href="{{ route('order') }}" class="btn btn-success btn-lg px-5 py-4 shadow"
                style="font-size: 1.5rem; text-decoration: none;">
                🧾 สั่งอาหาร
            </a>

            {{-- ปุ่ม ประวัติ / สมาชิก --}}
            <a href="{{ route('members.index') }}" class="btn btn-secondary btn-lg px-5 py-4 shadow"
                style="font-size: 1.5rem; text-decoration: none;">
                📜 ประวัติ / 👤 สมาชิก
            </a>

            {{-- ✅ ปุ่ม รายงานยอดขาย --}}
            <a href="{{ route('reports.index') }}" class="btn btn-info btn-lg px-5 py-4 shadow"
                style="font-size: 1.5rem; text-decoration: none;">
                📊 รายงานยอดขาย
            </a>
        </div>
    </div>
@endsection