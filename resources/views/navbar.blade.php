<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Default Title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* Navbar */
        .navbar-custom {
            background: linear-gradient(#00b300);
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">GreenTea</a>
        </div>

    </nav>



    <div class="container mt-4">
        @yield('content')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>