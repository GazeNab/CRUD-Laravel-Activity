<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; }
        .navbar { background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #fff; text-decoration: none; margin-right: 15px; }
        .container { background: #fff; max-width: 1000px; margin: 30px auto; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: #fff; }
        .btn { padding: 8px 14px; border: none; border-radius: 4px; color: #fff; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-green { background: #27ae60; }
        .btn-blue { background: #2980b9; }
        .btn-red { background: #c0392b; }
        .btn-gray { background: #7f8c8d; }
        input, select { width: 100%; padding: 8px; margin: 6px 0 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: #c0392b; font-size: 14px; margin-top: -8px; margin-bottom: 10px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .form-box { max-width: 450px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="navbar">
        <strong>Student Management System</strong>
        <div>
            @auth
                <a href="/students">Students</a>
                <form method="POST" action="/logout" style="display:inline;">
                    @csrf
                    <button class="btn btn-red">Logout</button>
                </form>
            @endauth
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>