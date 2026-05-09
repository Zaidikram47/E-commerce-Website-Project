@extends('layouts.app')
@section('title', config('app.name') . ' — Modern essentials')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white">
    <div class="absolute inset-0 opacity-20 [background-image:radial-gradient(circle_at_25%_25%,white_1px,transparent_1px),radial-gradient(circle_at_75%_75%,white_1px,transparent_1px)] [background-size:40px_40px]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block rounded-full bg-white/15 backdrop-blur px-3 py-1 text-xs font-medium tracking-wide uppercase">New season · curated picks</span>
            <h1 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight">
                Thoughtful goods<br>for everyday rituals.
            </h1>
            <p class="mt-5 text-lg text-white/85 max-w-lg">
                A small, hand-picked catalog of electronics, clothing, home, and accessories — built for people who care about how things feel.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ url('/products') }}" class="inline-flex items-center justify-center rounded-md bg-white text-indigo-700 px-6 py-3 font-semibold shadow hover:bg-indigo-50 transition">Shop the collection</a>
                <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center rounded-md ring-1 ring-white/40 px-6 py-3 font-semibold text-white hover:bg-white/10 transition">Contact us</a>
            </div>
        </div>
        <div class="relative hidden lg:block">
            <div class="absolute -top-6 -right-6 w-72 h-72 rounded-3xl bg-white/15 backdrop-blur-sm rotate-6"></div>
            <img src="https://picsum.photos/seed/zaid-hero/700/700" alt="Featured" class="relative w-full h-[28rem] rounded-3xl object-cover shadow-2xl ring-1 ring-white/30">
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Shop by category</h2>
            <p class="text-gray-600 mt-1">Four edits, all killer no filler.</p>
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($categories as $category)
            <a href="{{ url('/products?category_id='.$category->id) }}" class="group relative overflow-hidden rounded-xl ring-1 ring-gray-200 bg-white aspect-[4/3] flex items-end p-4 hover:ring-indigo-300 hover:shadow-lg transition">
                <img src="https://picsum.photos/seed/{{ $category->slug }}-cat/600/450" alt="" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:opacity-90 group-hover:scale-105 transition duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="relative text-white">
                    <div class="text-lg font-semibold">{{ $category->name }}</div>
                    <div class="text-xs opacity-90">{{ $category->products_count }} items</div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-white border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Featured products</h2>
                <p class="text-gray-600 mt-1">A few favorites picked for this week.</p>
            </div>
            <a href="{{ url('/products') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">See all →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featured as $product)
                <a href="{{ url('/products/'.$product->slug) }}" class="group card overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="aspect-square overflow-hidden bg-gray-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-4">
                        <div class="text-xs uppercase tracking-wide text-gray-500">{{ $product->category->name }}</div>
                        <div class="mt-1 font-semibold text-gray-900 group-hover:text-indigo-600 line-clamp-1">{{ $product->name }}</div>
                        <div class="mt-2 text-indigo-600 font-bold">${{ number_format((float) $product->price, 2) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
