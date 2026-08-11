<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <title>Welcome | GreenTea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        /* Navbar */
        .navbar-custom {
            background-color: #00b300;
            height: 60px;
            display: flex;
            align-items: center;
        }

        .navbar-custom .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 1.3rem;
            margin-left: 30px;
        }

        .navbar-custom .navbar-brand:hover {
            color: #006600;
        }

        .navbar-custom .nav-link {
            color: white;
            font-weight: bold;
            margin-right: 20px;
        }

        .navbar-custom .nav-link:hover {
            color: #006600;
        }

        /* ✅ ทำให้ภาพพื้นหลังเต็มหน้าจอ */
        .welcome-bg {
            background: url('{{ asset('images/welcomePOS.jpg') }}') no-repeat center center;
            background-size: cover;
            height: calc(100vh - 60px);
            /* ลบความสูง navbar ออก */
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">GreenTea</a>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/login">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/register">Register</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- ✅ ภาพเต็มหน้าจอ -->
    <div class="welcome-bg"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>