@extends('navbar')

@section('title', 'Register | GreenTea')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
        <div class="card shadow p-4" style="width: 400px; border-radius: 15px;">
            <h2 class="text-center mb-4 fw-bold" style="color: #00b300;">Register</h2>

            {{-- Toast Notification --}}
            @if(session('success') || $errors->any())
                <div id="toastNotification"
                    class="position-fixed top-0 start-50 translate-middle-x mt-3 p-3 rounded shadow d-flex align-items-center"
                    style="z-index: 1050; min-width: 300px; 
                                               background-color: {{ session('success') ? '#28a745' : '#dc3545' }};
                                               color: white; opacity: 0; transition: all 0.5s ease; transform: translateY(-50px);">

                    {{-- Icon --}}
                    <span style="font-size: 1.2rem; margin-right: 10px;">
                        {!! session('success') ? '&#10004;' : '&#10006;' !!}
                    </span>

                    {{-- Message --}}
                    <span>
                        @if(session('success'))
                            {{ session('success') }}
                        @elseif($errors->any())
                            {{ $errors->first() }}
                        @endif
                    </span>
                </div>

                <script>
                    const toast = document.getElementById('toastNotification');
                    // แสดง toast
                    setTimeout(() => {
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateY(0)';
                    }, 100);

                    // หายเองหลัง 3 วินาที
                    setTimeout(() => {
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(-50px)';
                        setTimeout(() => toast.remove(), 500);
                    }, 3000);
                </script>
            @endif

            {{-- ฟอร์ม Register --}}
            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" placeholder="Enter your name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email" class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password"
                        class="form-control" required>
                </div>


                <button type="submit" class="btn w-100" style="background-color: #00b300; color: white;">Register</button>
            </form>

            <p class="text-center mt-3">
                มีบัญชีอยู่แล้ว? <a href="{{ route('login') }}" style="color: #00b300; text-decoration: none;">Login</a>
            </p>
        </div>
    </div>
@endsection