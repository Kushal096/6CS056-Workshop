<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900 antialiased">

    @include('components.navbar')

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 md:px-6 md:py-8">
        @if (session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white px-4 py-4 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Training Institute Management System
    </footer>

</body>
</html>
