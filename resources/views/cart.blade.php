@extends('layouts.app')
@section('title', 'Your cart')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-8">Your cart</h1>

    @if (empty($items))
        <div class="card p-10 text-center">
            <div class="text-gray-600">Your cart is empty.</div>
            <a href="{{ url('/products') }}" class="btn-primary mt-6 inline-flex">Browse products</a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 card divide-y divide-gray-200">
                @foreach ($items as $item)
                    <div class="p-4 flex items-center gap-4">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded ring-1 ring-gray-200">
                        <div class="flex-1 min-w-0">
                            <a href="{{ url('/products/'.$item['slug']) }}" class="font-semibold text-gray-900 hover:text-indigo-600 line-clamp-1">{{ $item['name'] }}</a>
                            <div class="text-sm text-gray-600 mt-1">${{ number_format($item['price'], 2) }} each</div>
                            <form method="POST" action="{{ url('/cart/'.$item['product_id']) }}" class="mt-2 flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="0" value="{{ $item['quantity'] }}" class="input w-20 !py-1">
                                <button type="submit" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">Update</button>
                            </form>
                        </div>
                        <div class="text-right">
                            <div class="font-semibold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                            <form method="POST" action="{{ url('/cart/'.$item['product_id']) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-500">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="card p-6 h-fit">
                <h2 class="font-semibold text-gray-900 mb-4">Summary</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd class="font-medium">${{ number_format($total, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Shipping</dt><dd class="text-gray-500">Calculated at checkout</dd></div>
                </dl>
                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between text-base">
                    <span class="font-semibold">Total</span>
                    <span class="font-bold text-gray-900">${{ number_format($total, 2) }}</span>
                </div>
                <a href="{{ url('/checkout') }}" class="btn-primary w-full mt-6">Proceed to checkout</a>
                <a href="{{ url('/products') }}" class="block text-center mt-3 text-sm text-gray-600 hover:text-indigo-600">Continue shopping</a>
            </aside>
        </div>
    @endif
</section>
@endsection
