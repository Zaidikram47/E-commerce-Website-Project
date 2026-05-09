<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index');
    }

    public function data(): JsonResponse
    {
        $query = Product::with('category')->select('products.*');

        return DataTables::of($query)
            ->addColumn('image', fn (Product $p) => '<img src="'.e($p->image_url).'" alt="" class="w-12 h-12 rounded object-cover ring-1 ring-gray-200">')
            ->addColumn('category_name', fn (Product $p) => e(optional($p->category)->name ?? '—'))
            ->editColumn('price', fn (Product $p) => '$'.number_format((float) $p->price, 2))
            ->editColumn('is_featured', fn (Product $p) => $p->is_featured
                ? '<span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 px-2 py-0.5 text-xs font-medium">Featured</span>'
                : '<span class="text-gray-400 text-xs">—</span>')
            ->addColumn('action', function (Product $p) {
                $edit = '<a href="'.route('admin.products.edit', $p).'" class="btn-secondary !py-1 !px-2.5 !text-xs">Edit</a>';
                $delete = '<form method="POST" action="'.route('admin.products.destroy', $p).'" class="inline" onsubmit="return confirm(\'Delete this product?\')">'
                    .csrf_field().method_field('DELETE')
                    .'<button type="submit" class="btn-danger ml-1">Delete</button></form>';
                return '<div class="flex items-center">'.$edit.$delete.'</div>';
            })
            ->rawColumns(['image', 'is_featured', 'action'])
            ->toJson();
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product'    => new Product(['is_featured' => false, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->payload($request));
        return redirect()->route('admin.products.index')->with('success', "Product \"{$product->name}\" created.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request, $product));
        return redirect()->route('admin.products.index')->with('success', "Product \"{$product->name}\" updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', "Product \"{$name}\" deleted.");
    }

    private function payload(ProductRequest $request, ?Product $existing = null): array
    {
        $data = $request->safe()->only([
            'category_id', 'name', 'slug', 'description', 'price', 'stock', 'is_featured',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->string('image_url')->toString();
        } elseif (! $existing) {
            $data['image'] = null;
        }

        return $data;
    }
}
