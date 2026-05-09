@extends('layouts.admin')
@section('title', 'Order #'.$order->id)
@section('page-title', 'Order #'.$order->id)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:text-indigo-600">← Back to orders</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Line items</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase text-gray-500 border-b border-gray-200">
                    <th class="py-2 px-2 font-semibold">Product</th>
                    <th class="py-2 px-2 font-semibold text-right">Qty</th>
                    <th class="py-2 px-2 font-semibold text-right">Price</th>
                    <th class="py-2 px-2 font-semibold text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="py-2 px-2 font-medium text-gray-900">{{ $item->product_name }}</td>
                        <td class="py-2 px-2 text-right">{{ $item->quantity }}</td>
                        <td class="py-2 px-2 text-right">${{ number_format((float) $item->price, 2) }}</td>
                        <td class="py-2 px-2 text-right font-semibold">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t border-gray-200">
                    <td colspan="3" class="py-3 px-2 text-right font-semibold">Total</td>
                    <td class="py-3 px-2 text-right font-bold">${{ number_format((float) $order->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <aside class="space-y-4">
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Customer</h3>
            <div class="mt-2">
                <div class="font-semibold text-gray-900">{{ $order->customer_name }}</div>
                <div class="text-sm text-gray-600">{{ $order->customer_email }}</div>
                <div class="text-sm text-gray-600">{{ $order->customer_phone }}</div>
            </div>
        </div>
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Shipping</h3>
            <div class="mt-2 text-sm text-gray-700">
                {{ $order->address }}<br>
                {{ $order->city }}, {{ $order->postal_code }}
            </div>
        </div>
        <div class="card p-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Status</h3>
            <div class="mt-2 inline-flex items-center rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200 px-2.5 py-0.5 text-xs font-medium">
                {{ ucfirst($order->status) }}
            </div>
            <div class="text-xs text-gray-500 mt-3">Placed {{ $order->created_at->diffForHumans() }}</div>
        </div>
    </aside>
</div>
@endsection
