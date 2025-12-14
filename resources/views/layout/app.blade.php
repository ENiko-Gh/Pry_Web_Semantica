<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Clínica'))</title>

    {{-- Si usas Inertia --}}
    @inertiaHead

    {{-- Si usas Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @inertia

    {{-- Para vistas Blade tradicionales --}}
    @yield('content')
</body>

</html>