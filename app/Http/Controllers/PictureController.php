<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PictureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pictures = Picture::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('picture.index', compact('pictures'));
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
        $validated = $request->validate([
            'file_name' => 'required|string|max:255',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_header' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        $imagePath = $request->file('file')->store('pictures', 'public');

        Picture::create([
            'file_name' => $validated['file_name'],
            'file' => $imagePath,
            'is_header' => $validated['is_header'] ?? false,
            'order' => $validated['order'] ?? 0,
        ]);

        toast('Gambar berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Picture $picture)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Picture $picture)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $picture = Picture::findOrFail($id);
        $validated = $request->validate([
            'file_name' => 'required|string|max:255',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_header' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('file')) {
            // Delete the old image if it exists
            if ($picture->file) {
                Storage::disk('public')->delete($picture->file);
            }

            $imagePath = $request->file('file')->store('pictures', 'public');
            $validated['file'] = $imagePath;
        }

        $picture->update($validated);
        toast('Gambar berhasil diubah', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $picture = Picture::findOrFail($id);
        if ($picture->file) {
            Storage::disk('public')->delete($picture->file);
        }
        $picture->delete();


        toast('Gambar berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }
}
