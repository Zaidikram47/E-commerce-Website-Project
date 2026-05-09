@extends('layouts.app')
@section('title', 'Contact us')

@section('content')
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid lg:grid-cols-5 gap-8">
        <div class="lg:col-span-2">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900">Get in touch</h1>
            <p class="mt-3 text-gray-600">Questions, feedback, or wholesale inquiries — drop us a line and we'll respond within one business day.</p>

            <ul class="mt-8 space-y-4 text-sm">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex w-8 h-8 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H4.5A2.25 2.25 0 0 1 2.25 17.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5H4.5A2.25 2.25 0 0 0 2.25 6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                    </span>
                    <div>
                        <div class="font-medium text-gray-900">Email</div>
                        <div class="text-gray-600">hello@zaid-shop.test</div>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex w-8 h-8 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.04 12.04 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                    </span>
                    <div>
                        <div class="font-medium text-gray-900">Phone</div>
                        <div class="text-gray-600">+1 (555) 010-2026</div>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex w-8 h-8 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                    </span>
                    <div>
                        <div class="font-medium text-gray-900">Studio</div>
                        <div class="text-gray-600">221B Baker Street<br>London, UK</div>
                    </div>
                </li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <form method="POST" action="{{ url('/contact') }}" class="card p-6 space-y-5">
                @csrf
                @if (session('success'))
                    <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label" for="name">Your name</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="input mt-1" required>
                        @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="input mt-1" required>
                        @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="subject">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" class="input mt-1" required>
                    @error('subject')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="message">Message</label>
                    <textarea id="message" name="message" rows="6" class="input mt-1" required>{{ old('message') }}</textarea>
                    @error('message')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Send message</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
