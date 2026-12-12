<?php

namespace App\Http\Controllers;

use App\Models\Struktur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $strukturs = Struktur::first();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('struktur.index', compact('strukturs'));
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
        if (Struktur::exists()) {
            toast('Data Struktur sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:100000',
        ]);

        $imagePath = $request->file('image')->store('strukturs', 'public');

        $validated['image'] = $imagePath;

        Struktur::create([
            'image' => $validated['image'],
        ]);

        toast('Data Struktur berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Struktur $struktur)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Struktur $struktur)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Struktur $struktur)
    {
        $struktur = Struktur::firstOrFail();

        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:100000',
        ]);

        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($struktur->image && Storage::disk('public')->exists($struktur->image)) {
                Storage::disk('public')->delete($struktur->image);
            }

            // Store the new image
            $imagePath = $request->file('image')->store('strukturs', 'public');
            $validated['image'] = $imagePath;
        } else {
            // Keep the old image if no new image is uploaded
            $validated['image'] = $struktur->image;
        }

        $struktur->update($validated);
        toast('Data Struktur berhasil diupdate', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Struktur $struktur)
    {
        $struktur = Struktur::firstOrFail();

        // Delete the image if it exists
        if ($struktur->image && Storage::disk('public')->exists($struktur->image)) {
            Storage::disk('public')->delete($struktur->image);
        }

        $struktur->delete();
        toast('Data Struktur berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
    }
}
