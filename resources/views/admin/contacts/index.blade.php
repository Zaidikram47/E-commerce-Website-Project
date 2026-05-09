@extends('layouts.admin')
@section('title', 'Contacts')
@section('page-title', 'Contact submissions')

@section('content')
<div class="card p-6"
     x-data="{ open: false, current: { name: '', email: '', subject: '', message: '' } }"
     @open-contact.window="current = $event.detail; open = true">
    <p class="text-sm text-gray-600 mb-4">All messages submitted via the public contact form.</p>

    <div class="overflow-x-auto">
        <table id="adminContactsTable" class="w-full display" style="width:100%">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Received</th>
                    <th></th>
                </tr>
            </thead>
        </table>
    </div>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-black/40 flex items-center justify-center p-4" @click.self="open = false">
        <div class="bg-white rounded-lg shadow-xl ring-1 ring-gray-200 w-full max-w-lg overflow-hidden" @keydown.escape.window="open = false">
            <div class="p-5 border-b border-gray-200 flex items-start justify-between">
                <div>
                    <div class="text-xs uppercase tracking-wide text-gray-500">From</div>
                    <div class="font-semibold text-gray-900" x-text="current.name"></div>
                    <a class="text-sm text-indigo-600 hover:text-indigo-500" :href="'mailto:' + current.email" x-text="current.email"></a>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-600" @click="open = false" aria-label="Close">×</button>
            </div>
            <div class="p-5">
                <div class="text-xs uppercase tracking-wide text-gray-500">Subject</div>
                <div class="font-medium text-gray-900" x-text="current.subject"></div>
                <div class="mt-4 text-xs uppercase tracking-wide text-gray-500">Message</div>
                <p class="whitespace-pre-line text-sm text-gray-700 mt-1" x-text="current.message"></p>
            </div>
            <div class="px-5 py-3 bg-gray-50 flex justify-end">
                <button type="button" class="btn-secondary" @click="open = false">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#adminContactsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.contacts.data') }}',
            order: [[4, 'desc']],
            columns: [
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'subject', name: 'subject' },
                { data: 'message_short', name: 'message', orderable: false },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '160px' },
            ],
            pageLength: 10,
            language: { search: '', searchPlaceholder: 'Search submissions…' }
        });
    });
</script>
@endpush
