<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $visiMisi = VisiMisi::first();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('visi-misi.index', compact('visiMisi'));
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
        if (VisiMisi::exists()) {
            toast('Data Visi Misi sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
            'misi.*' => 'required|string',
        ]);

        $misi = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['misi'])),
            fn($item) => $item !== ''
        ));

        if (empty($misi)) {
            return back()
                ->withErrors(['misi' => 'Minimal satu misi harus diisi.'])
                ->withInput();
        }

        VisiMisi::create([
            'visi' => $validated['visi'],
            'misi' => $misi,
        ]);
        toast('Data Visi Misi berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(VisiMisi $visiMisi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisiMisi $visiMisi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $visiMisi = VisiMisi::firstOrFail();

        $validated = $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
            'misi.*' => 'required|string',
        ]);

        $misi = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['misi'])),
            fn($item) => $item !== ''
        ));

        if (empty($misi)) {
            return back()
                ->withErrors(['misi' => 'Minimal satu misi harus diisi.'])
                ->withInput();
        }

        $visiMisi->update([
            'visi' => $validated['visi'],
            'misi' => $misi,
        ]);
        toast('Data Visi Misi berhasil diupdate', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisiMisi $visiMisi)
    {
        $visiMisi = VisiMisi::firstOrFail();
        $visiMisi->delete();
        toast('Data Visi Misi berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');
        return redirect()->route('profil.visi-misi.index');
    }
}
