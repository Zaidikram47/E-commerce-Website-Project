<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-bold text-lg tracking-tight text-gray-900">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-gradient-to-br from-indigo-500 to-purple-600 text-white">Z</span>
                <span>{{ config('app.name') }}</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700">
                <a href="{{ url('/') }}" class="hover:text-indigo-600 transition">Home</a>
                <a href="{{ url('/products') }}" class="hover:text-indigo-600 transition">Products</a>
                <a href="{{ url('/contact') }}" class="hover:text-indigo-600 transition">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                @include('partials.cart-badge')
                @auth
                    <a href="{{ url('/admin') }}" class="hidden sm:inline-flex btn-secondary">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-medium text-gray-700 hover:text-indigo-600">Sign in</a>
                @endauth
            </div>
        </nav>
    </header>

    @if (session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid sm:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="font-semibold text-gray-900 mb-2">{{ config('app.name') }}</div>
                <p class="text-gray-600">A modern e-commerce demo built with Laravel, Tailwind, and Yajra DataTables.</p>
            </div>
            <div>
                <div class="font-semibold text-gray-900 mb-2">Shop</div>
                <ul class="space-y-1 text-gray-600">
                    <li><a href="{{ url('/products') }}" class="hover:text-indigo-600">All products</a></li>
                    <li><a href="{{ url('/cart') }}" class="hover:text-indigo-600">Cart</a></li>
                </ul>
            </div>
            <div>
                <div class="font-semibold text-gray-900 mb-2">Company</div>
                <ul class="space-y-1 text-gray-600">
                    <li><a href="{{ url('/contact') }}" class="hover:text-indigo-600">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-200 py-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
