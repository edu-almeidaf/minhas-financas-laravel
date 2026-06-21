<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('shared.head')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">
    @yield('content')
</body>
</html>
