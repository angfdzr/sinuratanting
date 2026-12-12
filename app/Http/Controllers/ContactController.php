<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = Contact::first();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus kontak ini?');
        return view('contact.index', compact('contact'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Contact::exists()) {
            toast('Kontak sudah ada, silahkan update kontak yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'main_phone' => 'required|string|max:20',
            'secondary_phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'label' => 'nullable|string|max:255',
        ]);

        Contact::create($validated);
        toast('Kontak berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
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
    public function update(Request $request)
    {
        $contact = Contact::firstOrFail();

        $validated = $request->validate([
            'main_phone' => 'required|string|max:20',
            'secondary_phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'label' => 'nullable|string|max:255',
        ]);

        $contact->update($validated);

        toast('Kontak berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('contacts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $contact = Contact::firstOrFail();

        $contact->delete();

        toast('Kontak berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('contacts.index');
    }
}
