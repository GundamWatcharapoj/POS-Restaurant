@extends('navbar')

@section('title', 'Login | GreenTea')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="height: 80vh; position: relative;">

        <div class="card shadow p-4" style="width: 350px; border-radius: 15px;">
            <h2 class="text-center mb-4 fw-bold" style="color: #00b300;">Login</h2>

            {{-- ฟอร์ม Login --}}
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" placeholder="asdsa@gmail.com"
                        class="form-control @if(session('error')) is-invalid custom-invalid @endif"
                        value="{{ old('email') }}" required>
                </div>

                {{-- รหัสผ่านพร้อมปุ่มลูกตา --}}
                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password"
                        class="form-control @if(session('error')) is-invalid custom-invalid @endif" required>

                    <!-- ปุ่มลูกตา -->
                    <button type="button" id="togglePassword" aria-label="Toggle password visibility"
                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); border: none; background: transparent; cursor: pointer;">
                        <i id="toggleIcon" class="bi bi-eye"
                            style="@if(session('error')) color: red; @endif font-size: 1.1rem;"></i>
                    </button>
                </div>

                <button type="submit" class="btn"
                    style="background-color: #00b300; color: white; width: 100%;">Login</button>
            </form>

            {{-- ลิงก์ไปหน้า Register --}}
            <p class="text-center mt-3">
                ยังไม่มีบัญชี? <a href="{{ route('register') }}" style="color: #00b300; text-decoration: none;">Register</a>
            </p>
        </div>
    </div>

    {{-- 🔹 Error Toast --}}
    @if (session('error'))
        <div id="loginToast" class="alert alert-danger alert-dismissible fade show" role="alert"
            style="position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); min-width: 300px; z-index: 1050; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 🔹 Styles --}}
    <style>
        .custom-invalid::placeholder {
            color: red !important;
            opacity: 1 !important;
        }

        .custom-invalid {
            border-color: red !important;
            box-shadow: 0 0 0 0.15rem rgba(255, 0, 0, 0.15) !important;
        }

        #togglePassword i {
            font-size: 1.1rem;
        }
    </style>

    {{-- 🔹 Script --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('toggleIcon');
            const passwordInput = document.getElementById('password');
            const emailInput = document.getElementById('email');
            const toastEl = document.getElementById('loginToast');

            // Toggle password visibility
            toggleBtn.addEventListener('click', function () {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.className = 'bi bi-eye-slash';
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.className = 'bi bi-eye';
                }
                // ถ้ามี error ให้สีแดงยังคงอยู่
                if (toastEl) toggleIcon.style.color = 'red';
                else toggleIcon.style.color = '';
            });

            // ถ้ามี error
            if (toastEl) {
                emailInput.classList.add('custom-invalid');
                passwordInput.classList.add('custom-invalid');
                toggleIcon.style.color = 'red';

                // 5 วินาทีแล้วหาย
                setTimeout(() => {
                    toastEl.classList.remove('show');
                    toastEl.classList.add('hide');
                    emailInput.classList.remove('custom-invalid');
                    passwordInput.classList.remove('custom-invalid');
                    toggleIcon.style.color = '';
                }, 5000);
            }
        });
    </script>
@endsection