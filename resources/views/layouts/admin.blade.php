<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900 min-h-screen">

    <div class="flex min-h-screen">
        <aside class="hidden md:flex md:flex-col w-64 bg-gray-900 text-gray-200">
            <div class="h-16 flex items-center px-6 border-b border-gray-800">
                <a href="{{ url('/admin') }}" class="flex items-center gap-2 font-bold tracking-tight text-white">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-gradient-to-br from-indigo-500 to-purple-600 text-white">Z</span>
                    <span>Admin</span>
                </a>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                @php
                    $links = [
                        ['/admin', 'Dashboard'],
                        ['/admin/products', 'Products'],
                        ['/admin/orders', 'Orders'],
                        ['/admin/contacts', 'Contacts'],
                    ];
                @endphp
                @foreach ($links as [$href, $label])
                    @php $active = request()->is(ltrim($href, '/').'*'); @endphp
                    <a href="{{ url($href) }}"
                       class="block rounded-md px-3 py-2 transition {{ $active ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="px-3 py-4 border-t border-gray-800">
                <a href="{{ url('/') }}" class="block rounded-md px-3 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white">View storefront</a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
                <h1 class="text-lg font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                <div class="flex items-center gap-3 text-sm">
                    @auth
                        <span class="text-gray-600">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-red-600">Sign out</button>
                        </form>
                    @endauth
                </div>
            </header>

            @if (session('success'))
                <div class="px-6 pt-4">
                    <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
