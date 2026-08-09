<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujuzi Shop Mall — @yield('title', 'Dashboard')</title><link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <div class="wrapper d-flex align-items-stretch">

        <nav id="sidebar">
            <div class="user-logo">
                <h3><b>{{ auth()->user()->name }}</b><br>Admin Dashboard</h3>
            </div>
            <ul class="list-unstyled components mb-5">
                <li class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <a href="{{ route('products.index') }}">Products</a>
                </li>
                <li class="{{ request()->routeIs('stock.*') ? 'active' : '' }}">
                     <a href="{{ route('stock.index') }}">Stock In / Out</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Sign Out</a>
                    </form>
                </li>
            </ul>
        </nav>

        <div id="content" class="p-4 p-md-5">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>

    </div>
</body>
</html>