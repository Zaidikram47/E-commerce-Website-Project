@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 mb-8">Checkout</h1>

    <div class="grid lg:grid-cols-3 gap-8">
        <form method="POST" action="{{ url('/checkout') }}" class="lg:col-span-2 card p-6 space-y-6">
            @csrf
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Contact details</h2>
                <p class="text-sm text-gray-600">We'll send your order confirmation here.</p>
                <div class="mt-4 grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label" for="customer_name">Full name</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="input mt-1" required>
                        @error('customer_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="customer_email">Email</label>
                        <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" class="input mt-1" required>
                        @error('customer_email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="customer_phone">Phone</label>
                        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="input mt-1" required>
                        @error('customer_phone')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h2 class="text-lg font-semibold text-gray-900">Shipping address</h2>
                <div class="mt-4 grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="label" for="address">Street address</label>
                        <input id="address" name="address" value="{{ old('address') }}" class="input mt-1" required>
                        @error('address')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="city">City</label>
                        <input id="city" name="city" value="{{ old('city') }}" class="input mt-1" required>
                        @error('city')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="postal_code">Postal code</label>
                        <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}" class="input mt-1" required>
                        @error('postal_code')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-xs text-gray-500">By placing this order you agree to our (imaginary) terms.</p>
                <button type="submit" class="btn-primary">Place order</button>
            </div>
        </form>

        <aside class="card p-6 h-fit">
            <h2 class="font-semibold text-gray-900 mb-4">Order summary</h2>
            <ul class="divide-y divide-gray-200">
                @foreach ($items as $item)
                    <li class="py-3 flex items-center gap-3">
                        <img src="{{ $item['image'] }}" alt="" class="w-12 h-12 rounded object-cover ring-1 ring-gray-200">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-900 line-clamp-1">{{ $item['name'] }}</div>
                            <div class="text-xs text-gray-500">Qty {{ $item['quantity'] }} · ${{ number_format($item['price'], 2) }}</div>
                        </div>
                        <div class="text-sm font-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between text-base">
                <span class="font-semibold">Total</span>
                <span class="font-bold text-gray-900">${{ number_format($total, 2) }}</span>
            </div>
        </aside>
    </div>
</section>
@endsection
