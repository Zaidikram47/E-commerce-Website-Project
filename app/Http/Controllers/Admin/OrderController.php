<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index');
    }

    public function data(): JsonResponse
    {
        $query = Order::withCount('items')->select('orders.*');

        return DataTables::of($query)
            ->editColumn('id', fn (Order $o) => '#'.$o->id)
            ->editColumn('total', fn (Order $o) => '$'.number_format((float) $o->total, 2))
            ->editColumn('status', function (Order $o) {
                $colors = [
                    'pending'   => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
                    'paid'      => 'bg-green-50 text-green-700 ring-green-200',
                    'shipped'   => 'bg-blue-50 text-blue-700 ring-blue-200',
                    'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
                ];
                $cls = $colors[$o->status] ?? 'bg-gray-50 text-gray-700 ring-gray-200';
                return '<span class="inline-flex items-center rounded-full ring-1 px-2 py-0.5 text-xs font-medium '.$cls.'">'.e(ucfirst($o->status)).'</span>';
            })
            ->editColumn('created_at', fn (Order $o) => $o->created_at->format('M j, Y · g:i a'))
            ->addColumn('action', fn (Order $o) => '<a href="'.route('admin.orders.show', $o).'" class="btn-secondary !py-1 !px-2.5 !text-xs">View</a>')
            ->rawColumns(['status', 'action'])
            ->toJson();
    }

    public function show(Order $order): View
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }
}
