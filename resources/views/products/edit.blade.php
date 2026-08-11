@extends('navbarlogout')

@section('title', 'แก้ไขสินค้า | GreenTea')

@section('content')
    <div class="container pt-2">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header text-white fw-bold"
                        style="background: linear-gradient(90deg, #ff9900, #ff6600);">
                        ✎ แก้ไขสินค้า
                    </div>
                    <div class="card-body bg-light">

                        {{-- แสดง Error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ฟอร์มแก้ไขสินค้า --}}
                        <form id="editForm" action="{{ route('products.update', $product->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">ชื่อสินค้า</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name', $product->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">หมวดหมู่</label>
                                <input type="text" name="category" id="category" class="form-control"
                                    value="{{ old('category', $product->category) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">ราคา (฿)</label>
                                <input type="number" name="price" id="price" class="form-control" step="0.01"
                                    value="{{ old('price', $product->price) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">เปลี่ยนรูปภาพ (ถ้ามี)</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                @if ($product->image)
                                    <img src="{{ asset('storage/images/' . $product->image) }}" alt="current image"
                                        class="img-thumbnail mt-2" width="150">
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="note" class="form-label">หมายเหตุ</label>
                                <textarea name="note" id="note"
                                    class="form-control">{{ old('note', $product->note) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">สถานะ</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="available" {{ $product->status == 'available' ? 'selected' : '' }}>
                                        available</option>
                                    <option value="unavailable" {{ $product->status == 'unavailable' ? 'selected' : '' }}>
                                        unavailable</option>
                                </select>
                            </div>
                        </form>

                        {{-- ปุ่มบันทึกและลบ --}}
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('main') }}" class="btn btn-secondary">⬅ กลับ</a>

                            <div class="d-flex gap-2">
                                {{-- ฟอร์มลบสินค้า แยก --}}
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('⚠️ แน่ใจหรือไม่ที่จะลบสินค้านี้?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">🗑 ลบสินค้า</button>
                                </form>

                                {{-- ปุ่มบันทึก --}}
                                <button type="submit" class="btn btn-warning" form="editForm">
                                    💾 บันทึกการแก้ไข
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection