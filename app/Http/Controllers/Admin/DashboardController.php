<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'orderCount'   => Order::count(),
            'revenue'      => (float) Order::sum('total'),
            'contactCount' => Contact::count(),
            'recentOrders' => Order::latest()->take(5)->get(),
        ]);
    }
}
