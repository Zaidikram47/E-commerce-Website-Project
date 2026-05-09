@extends('layouts.app')
@section('title', $product->name)

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ url('/') }}" class="hover:text-indigo-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ url('/products') }}" class="hover:text-indigo-600">Products</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-10 items-start">
        <div class="card overflow-hidden">
            <div class="aspect-square bg-gray-100">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        <div>
            <div class="text-xs font-semibold tracking-wide uppercase text-indigo-600">{{ $product->category->name }}</div>
            <h1 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-gray-900">{{ $product->name }}</h1>

            <div class="mt-4 flex items-baseline gap-3">
                <span class="text-3xl font-bold text-gray-900">${{ number_format((float) $product->price, 2) }}</span>
                @if ($product->stock > 0)
                    <span class="inline-flex items-center rounded-full bg-green-50 text-green-700 ring-1 ring-green-200 px-2.5 py-0.5 text-xs font-medium">In stock · {{ $product->stock }} left</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-red-50 text-red-700 ring-1 ring-red-200 px-2.5 py-0.5 text-xs font-medium">Out of stock</span>
                @endif
            </div>

            <p class="mt-6 text-gray-600 leading-relaxed">{{ $product->description }}</p>

            @if ($product->stock > 0)
                <form method="POST" action="{{ url('/cart/add/'.$product->id) }}" class="mt-8 flex items-stretch gap-3 max-w-md">
                    @csrf
                    <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="input w-24">
                    <button type="submit" class="btn-primary flex-1">Add to cart</button>
                </form>
            @endif

            <ul class="mt-10 grid grid-cols-2 gap-4 text-sm text-gray-600 border-t border-gray-200 pt-6">
                <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Free shipping over $75</li>
                <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-indigo-500"></span> 30-day easy returns</li>
                <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Secure checkout</li>
                <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Friendly support</li>
            </ul>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <div class="mt-20">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight mb-6">You might also like</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($related as $r)
                    <a href="{{ url('/products/'.$r->slug) }}" class="group card overflow-hidden hover:shadow-lg transition">
                        <div class="aspect-square overflow-hidden bg-gray-100">
                            <img src="{{ $r->image_url }}" alt="{{ $r->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="p-3">
                            <div class="text-sm font-medium text-gray-900 line-clamp-1">{{ $r->name }}</div>
                            <div class="mt-1 text-indigo-600 font-semibold text-sm">${{ number_format((float) $r->price, 2) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
