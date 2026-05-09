<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'featured' => Product::with('category')->where('is_featured', true)->latest()->take(6)->get(),
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }
}
