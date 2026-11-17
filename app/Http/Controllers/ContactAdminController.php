<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\View\View;

class ContactAdminController extends Controller
{
    public function index(): View
    {
        $contacts = Contact::latest('id')->paginate(10);

        return view('contacts.index', compact('contacts'));
    }

    public function show(Contact $contact): View
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('contacts.show', compact('contact'));
    }
}
