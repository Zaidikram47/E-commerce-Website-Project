@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @php
        $cards = [
            ['Products', $productCount, 'bg-indigo-500', route('admin.products.index')],
            ['Orders', $orderCount, 'bg-emerald-500', route('admin.orders.index')],
            ['Revenue', '$'.number_format($revenue, 2), 'bg-amber-500', route('admin.orders.index')],
            ['Contacts', $contactCount, 'bg-pink-500', route('admin.contacts.index')],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $accent, $href])
        <a href="{{ $href }}" class="card p-5 hover:shadow-md transition group">
            <div class="text-sm text-gray-500">{{ $label }}</div>
            <div class="mt-2 text-2xl font-bold text-gray-900">{{ $value }}</div>
            <div class="mt-3 inline-block h-1 w-10 rounded-full {{ $accent }} group-hover:w-16 transition-all"></div>
        </a>
    @endforeach
</div>

<div class="mt-8 card p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-900">Recent orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all →</a>
    </div>

    @if ($recentOrders->isEmpty())
        <div class="text-sm text-gray-500 py-6 text-center">No orders yet — go place a test order from the storefront.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase text-gray-500 border-b border-gray-200">
                        <th class="py-2 px-2 font-semibold">#</th>
                        <th class="py-2 px-2 font-semibold">Customer</th>
                        <th class="py-2 px-2 font-semibold">Email</th>
                        <th class="py-2 px-2 font-semibold">Total</th>
                        <th class="py-2 px-2 font-semibold">Placed</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="py-2 px-2 font-medium">#{{ $order->id }}</td>
                            <td class="py-2 px-2">{{ $order->customer_name }}</td>
                            <td class="py-2 px-2 text-gray-600">{{ $order->customer_email }}</td>
                            <td class="py-2 px-2 font-semibold">${{ number_format((float) $order->total, 2) }}</td>
                            <td class="py-2 px-2 text-gray-600">{{ $order->created_at->diffForHumans() }}</td>
                            <td class="py-2 px-2 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-500 text-xs font-medium">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
