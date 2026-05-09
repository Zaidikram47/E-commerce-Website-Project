@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp
<a href="{{ url('/cart') }}" class="relative inline-flex items-center gap-1 rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-indigo-600 transition">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-5 h-5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.5l1.5 12.75a1.5 1.5 0 0 0 1.5 1.35h11.25a1.5 1.5 0 0 0 1.5-1.275l1.275-7.65H6" />
        <circle cx="9" cy="20" r="1.25" />
        <circle cx="17" cy="20" r="1.25" />
    </svg>
    <span class="hidden sm:inline">Cart</span>
    @if ($cartCount > 0)
        <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-indigo-600 text-white text-[11px] font-semibold">{{ $cartCount }}</span>
    @endif
</a>
