@extends('layouts.admin')
@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
<div class="card p-6">
    <p class="text-sm text-gray-600 mb-4">Every checkout from the storefront lands here.</p>
    <div class="overflow-x-auto">
        <table id="adminOrdersTable" class="w-full display" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Placed</th>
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
        $('#adminOrdersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.orders.data') }}',
            order: [[0, 'desc']],
            columns: [
                { data: 'id', name: 'id' },
                { data: 'customer_name', name: 'customer_name' },
                { data: 'customer_email', name: 'customer_email' },
                { data: 'items_count', name: 'items_count', orderable: false, searchable: false },
                { data: 'total', name: 'total' },
                { data: 'status', name: 'status' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '70px' },
            ],
            pageLength: 10,
            language: { search: '', searchPlaceholder: 'Search orders…' }
        });
    });
</script>
@endpush
