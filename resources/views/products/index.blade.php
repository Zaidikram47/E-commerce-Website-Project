@extends('layouts.app')
@section('title', 'Products')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900">All products</h1>
        <p class="text-gray-600 mt-2">Browse the entire catalog. Search, sort, and filter — all server-side via Yajra DataTables.</p>
    </div>

    <div class="card p-4 sm:p-6">
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <label class="label">Filter by category</label>
            <select id="categoryFilter" class="input max-w-xs">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table id="productsTable" class="w-full display" style="width:100%">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const initialCategory = new URLSearchParams(window.location.search).get('category_id') || '';
        const select = document.getElementById('categoryFilter');
        if (initialCategory) select.value = initialCategory;

        const table = $('#productsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ url('/products/data') }}',
                data: function (d) { d.category_id = select.value; }
            },
            order: [[1, 'asc']],
            columns: [
                { data: 'image', name: 'image', orderable: false, searchable: false, width: '70px' },
                { data: 'name', name: 'name' },
                { data: 'category_name', name: 'category.name', orderable: false },
                { data: 'price', name: 'price' },
                { data: 'stock', name: 'stock' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px' },
            ],
            pageLength: 10,
            language: { search: '', searchPlaceholder: 'Search products…' }
        });

        select.addEventListener('change', () => table.draw());
    });
</script>
@endpush
