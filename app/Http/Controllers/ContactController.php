<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact');
    }

    public function submit(ContactRequest $request): RedirectResponse
    {
        Contact::create($request->validated());

        return redirect('/contact')
            ->with('success', "Thanks {$request->input('name')} — your message has been received. We'll be in touch shortly.");
    }
}
