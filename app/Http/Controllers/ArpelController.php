<?php

namespace App\Http\Controllers;

use App\Models\Arpel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArpelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $arpels = Arpel::orderBy('order')
            ->orderBy('id')
            ->get();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('arpel.index', compact('arpels'));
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
            'title' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'order' => 'nullable|integer',
        ]);

        $imagePath = $request->file('image')->store('area-pelayanan', 'public');

        Arpel::create([
            'title' => $validated['title'],
            'image' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        toast('Data Area Pelayanan berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end')
            ->flash();

        return redirect()->route('publikasi.arpels.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Arpel $arpel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arpel $arpel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Arpel $arpel)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'order' => 'nullable|integer',
        ]);

        $data = [
            'title' => $validated['title'],
            'order' => $validated['order'] ?? 0,
        ];

        if ($request->hasFile('image')){
            if ($arpel->image){
                Storage::disk('public')->delete($arpel->image);
            }

            $data['image'] = $request->file('image')->store('area-pelayanan', 'public');
        }

        $arpel->update($data);

        toast('Data Area Pelayanan berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end')
            ->flash();

        return redirect()->route('publikasi.arpels.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arpel $arpel)
    {
        if ($arpel->image){
            Storage::disk('public')->delete($arpel->image);
        }

        $arpel->delete();

        toast('Data Area Pelayanan berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end')
            ->flash();

        return redirect()->route('publikasi.arpels.index');
    }
}
