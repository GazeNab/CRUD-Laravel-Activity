<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="navbar">
        <strong>Student Management <span>System</span></strong>
        <div>
            @auth
                <a href="/students" class="nav-link">Students</a>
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