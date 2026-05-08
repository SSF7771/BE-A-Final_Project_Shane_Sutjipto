<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/items">PT Londo Bell</a>

            <div class="d-flex align-items-center">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2 btn-sm px-3">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-light text-primary fw-bold btn-sm px-3">
                        Register
                    </a>
                @else
                    <span class="text-white me-3 small">
                        Logged in as: <strong>{{ Auth::user()->name }}</strong>
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm px-3">
                            Logout
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>

</html>