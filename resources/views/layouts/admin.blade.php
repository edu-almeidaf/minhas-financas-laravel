<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('shared.head')
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">
    <x-admin.header />

    <main class="container mx-auto max-w-6xl py-10 px-6">
        <x-flash />

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
