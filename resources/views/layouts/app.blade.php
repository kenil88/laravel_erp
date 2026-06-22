<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'فواتير عربي')</title>

    {{-- Cairo Arabic font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js via CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Cairo', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">
                فواتير عربي
            </a>
            <div class="flex gap-4 text-sm font-medium">
                <a href="{{ route('invoices.create') }}" class="text-gray-600 hover:text-indigo-600 transition">
                    فاتورة جديدة
                </a>
                <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-indigo-600 transition">
                    الفواتير
                </a>
                <a href="{{ route('customers.create') }}" class="text-gray-600 hover:text-indigo-600 transition">
                    عميل جديد
                </a>
                <a href="{{ route('customers.index') }}" class="text-gray-600 hover:text-indigo-600 transition">
                    العملاء
                </a>
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    <div class="max-w-7xl mx-auto px-4 mt-4">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-cloak
                 class="bg-green-50 border border-green-300 text-green-800 rounded-lg px-4 py-3 flex justify-between items-center mb-4">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-800 text-lg leading-none">&times;</button>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-cloak
                 class="bg-red-50 border border-red-300 text-red-800 rounded-lg px-4 py-3 flex justify-between items-center mb-4">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="text-red-600 hover:text-red-800 text-lg leading-none">&times;</button>
            </div>
        @endif
    </div>

    {{-- Page content --}}
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
