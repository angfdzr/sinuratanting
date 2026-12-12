<?php

namespace App\Http\Controllers;

use App\Models\Sosmed;
use Illuminate\Http\Request;

class SosmedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sosmeds = Sosmed::all();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('sosmed.index', compact('sosmeds'));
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
        $id = $request->id;

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'link' => 'required|url|max:255',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama Sosial Media harus diisi.',
            'icon.required' => 'Icon harus diisi.',
            'link.required' => 'Link harus diisi.',
            'link.url' => 'Link harus berupa URL yang valid.',
            'is_active.required' => 'Status aktif harus dipilih.',
        ]);

        Sosmed::updateOrCreate(
            ['id' => $id],
            [
                'name' => $request->name,
                'icon' => $request->icon,
                'link' => $request->link,
                'is_active' => $request->is_active,
            ]
        );

        toast('Sosial Media berhasil disimpan.', 'success')
            ->autoClose(3000)
            ->position('top-end')
            ->flash();

        return redirect()->route('sosmeds.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sosmed $sosmed)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sosmed $sosmed)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sosmed $sosmed)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sosmed = Sosmed::findOrFail($id);
        $sosmed->delete();

        toast('Sosial Media berhasil dihapus.', 'success')
            ->autoClose(3000)
            ->position('top-end')
            ->flash();

        return redirect()->route('sosmeds.index');
    }
}
