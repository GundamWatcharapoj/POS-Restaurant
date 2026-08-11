@extends('navbarlogout')

@section('title', 'เพิ่มสินค้า | GreenTea')

@section('content')
    <div class="container pt-2">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header text-white fw-bold"
                        style="background: linear-gradient(90deg, #00b300, #009900);">
                        เพิ่มสินค้าใหม่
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

                        {{-- ฟอร์มเพิ่มสินค้า --}}
                        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">ชื่อสินค้า</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">หมวดหมู่</label>
                                <input type="text" name="category" id="category" class="form-control"
                                    value="{{ old('category') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">ราคา (฿)</label>
                                <input type="number" name="price" id="price" class="form-control" step="0.01"
                                    value="{{ old('price') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">รูปภาพ</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                            </div>

                            <div class="mb-3">
                                <label for="note" class="form-label">หมายเหตุ</label>
                                <textarea name="note" id="note" class="form-control">{{ old('note') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">สถานะ</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>available
                                    </option>
                                    <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>
                                        unavailable</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('main') }}" class="btn btn-success">⬅ กลับ</a>
                                <button type="submit" class="btn btn-success">💾 บันทึกสินค้า</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection