@extends('layouts.app')
@section('title', 'Order confirmed')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="card p-8 text-center">
        <div class="mx-auto w-14 h-14 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </div>
        <h1 class="mt-4 text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">Thanks, {{ $order->customer_name }}!</h1>
        <p class="mt-2 text-gray-600">Your order <span class="font-semibold text-gray-900">#{{ $order->id }}</span> is being processed. A confirmation will be sent to <span class="font-medium">{{ $order->customer_email }}</span>.</p>

        <div class="mt-8 text-left">
            <h2 class="font-semibold text-gray-900 mb-3">Order details</h2>
            <ul class="divide-y divide-gray-200 ring-1 ring-gray-200 rounded-md overflow-hidden">
                @foreach ($order->items as $item)
                    <li class="px-4 py-3 flex items-center justify-between text-sm">
                        <div>
                            <div class="font-medium text-gray-900">{{ $item->product_name }}</div>
                            <div class="text-gray-500 text-xs">Qty {{ $item->quantity }} · ${{ number_format((float) $item->price, 2) }}</div>
                        </div>
                        <div class="font-semibold">${{ number_format($item->subtotal, 2) }}</div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 flex justify-between text-base">
                <span class="font-semibold">Total</span>
                <span class="font-bold text-gray-900">${{ number_format((float) $order->total, 2) }}</span>
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ url('/products') }}" class="btn-primary">Keep shopping</a>
        </div>
    </div>
</section>
@endsection
