<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('admin.contacts.index');
    }

    public function data(): JsonResponse
    {
        $query = Contact::query()->select('contacts.*');

        return DataTables::of($query)
            ->editColumn('created_at', fn (Contact $c) => $c->created_at->format('M j, Y · g:i a'))
            ->addColumn('message_short', fn (Contact $c) => e(\Illuminate\Support\Str::limit($c->message, 80)))
            ->addColumn('action', function (Contact $c) {
                $message = htmlspecialchars($c->message, ENT_QUOTES);
                $name = htmlspecialchars($c->name, ENT_QUOTES);
                $email = htmlspecialchars($c->email, ENT_QUOTES);
                $subject = htmlspecialchars($c->subject, ENT_QUOTES);
                $view = '<button type="button" class="btn-secondary !py-1 !px-2.5 !text-xs"
                    @click="$dispatch(\'open-contact\', { name: \''.$name.'\', email: \''.$email.'\', subject: \''.$subject.'\', message: \''.$message.'\' })">View</button>';
                $delete = '<form method="POST" action="'.route('admin.contacts.destroy', $c).'" class="inline" onsubmit="return confirm(\'Delete this submission?\')">'
                    .csrf_field().method_field('DELETE')
                    .'<button type="submit" class="btn-danger ml-1">Delete</button></form>';
                return '<div class="flex items-center">'.$view.$delete.'</div>';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact submission deleted.');
    }
}
