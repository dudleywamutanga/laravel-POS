<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ujuzi Shop Mall') }}</title><link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="d-flex align-items-center justify-content-center vh-100"
         style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
        <div class="card shadow-lg border-0" style="width: 100%; max-width: 420px;">
            <div class="card-body p-5">
                <h3 class="text-center mb-4 fw-bold">Ujuzi Shop Mall</h3>
                {{ $slot }}
                <p class="text-center text-muted mt-4 mb-0" style="font-size: 12px;">
                    Inventory Management System
                </p>
            </div>
        </div>
    </div>
</body>
</html>