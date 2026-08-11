@extends('navbarlogout')

@section('title', 'เพิ่มสมาชิกใหม่ | GreenTea')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-success text-white text-center py-3 rounded-top-4">
                        <h4 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Member</h4>
                    </div>

                    <div class="card-body p-4">
                        {{-- ✅ Alert Success --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- ❌ Alert Errors --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>เกิดข้อผิดพลาด:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 📝 Form --}}
                        <form action="{{ route('members.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">ชื่อสมาชิก</label>
                                <input type="text" class="form-control form-control-lg rounded-3 shadow-sm" id="name"
                                    name="name" value="{{ old('name') }}" placeholder="กรอกชื่อเต็มของสมาชิก" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">เบอร์โทร</label>
                                <input type="text" class="form-control form-control-lg rounded-3 shadow-sm" id="phone"
                                    name="phone" value="{{ old('phone') }}" placeholder="เช่น 0812345678" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">อีเมล</label>
                                <input type="email" class="form-control form-control-lg rounded-3 shadow-sm" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="example@email.com" required>
                            </div>

                            <div class="mb-4">
                                <label for="address" class="form-label fw-semibold">ที่อยู่</label>
                                <textarea class="form-control form-control-lg rounded-3 shadow-sm" id="address"
                                    name="address" rows="3" placeholder="กรอกที่อยู่ของสมาชิก"
                                    required>{{ old('address') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg rounded-3 shadow-sm">
                                    <i class="bi bi-save me-2"></i>บันทึกข้อมูล
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center py-3 bg-light rounded-bottom-4">
                        <a href="{{ route('members.index') }}" class="text-decoration-none text-success fw-semibold">
                            <i class="bi bi-arrow-left-circle me-1"></i> กลับไปหน้ารายชื่อสมาชิก
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection