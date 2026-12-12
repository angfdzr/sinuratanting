<?php

namespace App\Http\Controllers;

use App\Models\TataCara;
use Illuminate\Http\Request;

class TataCaraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tataCara = TataCara::first();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('tata-cara.index', compact('tataCara'));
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
        if (TataCara::exists()) {
            toast('Data Tata Cara sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        TataCara::create([
            'content' => $validated['content'],
        ]);

        toast('Data Tata Cara berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.tata-cara.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(TataCara $tataCara)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TataCara $tataCara)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $tataCara = TataCara::firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $tataCara->update([
            'content' => $validated['content'],
        ]);

        toast('Data Tata Cara berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.tata-cara.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TataCara $tataCara)
    {
        $tataCara = TataCara::firstOrFail();
        $tataCara->delete();

        toast('Data Tata Cara berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.tata-cara.index');
    }
}
