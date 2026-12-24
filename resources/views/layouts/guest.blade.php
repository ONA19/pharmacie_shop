<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="w-100" style="max-width: 480px;">
            <div class="text-center mb-4">
                <a class="text-decoration-none fw-bold fs-4" href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
            </div>
            {{ $slot }}
        </div>
    </main>
</body>
</html>
