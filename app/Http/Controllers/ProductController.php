<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Product::with('category')->select('products.*');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        return DataTables::of($query)
            ->addColumn('image', fn (Product $p) => '<img src="'.e($p->image_url).'" alt="'.e($p->name).'" class="w-14 h-14 rounded object-cover ring-1 ring-gray-200">')
            ->editColumn('name', fn (Product $p) => '<a href="'.url('/products/'.$p->slug).'" class="font-medium text-gray-900 hover:text-indigo-600">'.e($p->name).'</a>')
            ->addColumn('category_name', fn (Product $p) => e(optional($p->category)->name ?? '—'))
            ->editColumn('price', fn (Product $p) => '$'.number_format((float) $p->price, 2))
            ->addColumn('action', fn (Product $p) => '<a href="'.url('/products/'.$p->slug).'" class="btn-primary !py-1.5 !px-3 !text-xs">View</a>')
            ->rawColumns(['image', 'name', 'action'])
            ->toJson();
    }

    public function show(Product $product): View
    {
        $product->load('category');
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
