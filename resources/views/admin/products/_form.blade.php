@csrf
@if (isset($product) && $product->exists)
    @method('PUT')
@endif

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card p-6 space-y-5">
        <div>
            <label class="label" for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" class="input mt-1" required>
            @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="slug">Slug <span class="text-xs text-gray-500 font-normal">(leave blank to auto-generate)</span></label>
            <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="input mt-1">
            @error('slug')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="description">Description</label>
            <textarea id="description" name="description" rows="6" class="input mt-1" required>{{ old('description', $product->description) }}</textarea>
            @error('description')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="label" for="price">Price (USD)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" class="input mt-1" required>
                @error('price')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="stock">Stock</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="input mt-1" required>
                @error('stock')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="category_id">Category</label>
                <select id="category_id" name="category_id" class="input mt-1" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <label class="label">Image</label>
            @if ($product->exists && $product->image)
                <img src="{{ $product->image_url }}" alt="" class="mt-2 w-full aspect-square object-cover rounded-md ring-1 ring-gray-200">
            @endif
            <div class="mt-3">
                <label class="text-xs text-gray-600" for="image">Upload file</label>
                <input id="image" type="file" name="image" accept="image/*" class="block w-full text-sm mt-1 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:text-indigo-700 file:px-3 file:py-1.5 file:text-xs file:font-semibold hover:file:bg-indigo-100">
                @error('image')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mt-3">
                <label class="text-xs text-gray-600" for="image_url">Or use URL</label>
                <input id="image_url" name="image_url" type="url" placeholder="https://..." value="{{ old('image_url') }}" class="input mt-1">
                @error('image_url')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="card p-6">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <span class="text-sm font-medium text-gray-900">Featured on home</span>
            </label>
            <p class="text-xs text-gray-500 mt-1">Featured items show up in the home page hero grid.</p>
        </div>

        <div class="flex flex-col gap-2">
            <button type="submit" class="btn-primary">{{ $product->exists ? 'Update product' : 'Create product' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</div>
