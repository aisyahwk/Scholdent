<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::with('user')->latest()->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.contact');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'number' => 'required|string|max:20',
            'message'    => 'required|string',
        ]);

        Contact::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'name'    => $request->name,
            'email'   => $request->email,
            'number'  => $request->number,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success','Pesan berhasil dikirim!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $contact = Contact::findOrFail($id);
        $contact->reply = $request->reply;
        $contact->save();

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    public function history()
    {
        $contacts = Contact::where('user_id', Auth::id())->latest()->get();
        return view('user.history', compact('contacts'));
    }


}
