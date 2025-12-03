<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>

<body class="bg-gray-100">
    @include('layouts.customer-navbar')

    <!-- Main Content with top padding for fixed navbar -->
    <main class="pt-16 min-h-screen">
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>
