@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<div class="card p-6">
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-600">Manage the catalog. Edits propagate immediately to the storefront.</p>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">+ New product</a>
    </div>

    <div class="overflow-x-auto">
        <table id="adminProductsTable" class="w-full display" style="width:100%">
            <thead>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th></th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#adminProductsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.products.data') }}',
            order: [[1, 'asc']],
            columns: [
                { data: 'image', name: 'image', orderable: false, searchable: false, width: '70px' },
                { data: 'name', name: 'name' },
                { data: 'category_name', name: 'category.name', orderable: false },
                { data: 'price', name: 'price' },
                { data: 'stock', name: 'stock' },
                { data: 'is_featured', name: 'is_featured' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '160px' },
            ],
            pageLength: 10,
            language: { search: '', searchPlaceholder: 'Search products…' }
        });
    });
</script>
@endpush
