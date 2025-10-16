<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();
        return view('admin.contact.index', compact('contacts'));
    }

    // Show create form
    public function create()
    {
        return view('admin.contact.create');
    }

    // Store new contact
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:10',
            'city' => 'required',
            'course' => 'required',
            'message' => 'required'
        ]);
        Contact::create($validated);
        return redirect()->back()->with('success', 'Contact submitted successfully');
    }



    // Show edit form
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.edit', compact('contact'));
    }

    // Update existing contact
    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|min:10',
            'city' => 'required',
            'course' => 'required',
            'message' => 'required'
        ]);

        $contact->update($validated);

        return redirect()->route('contact.index')->with('success', 'Contact updated successfully!');
    }

      

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contact.index')->with('success', 'Contact deleted successfully!');
    }
}
