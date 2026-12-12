<?php

namespace App\Http\Controllers;

use App\Models\Syarat;
use Illuminate\Http\Request;

class SyaratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $syarat = Syarat::first();
        confirmDelete('Hapus Data', 'Apakah Anda yakin ingin menghapus data ini?');
        return view('syarat.index', compact('syarat'));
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
        if (Syarat::exists()) {
            toast('Data Syarat sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        Syarat::create([
            'content' => $validated['content'],
        ]);

        toast('Data Syarat berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.syarat-layanan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Syarat $syarat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Syarat $syarat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $syarat = Syarat::firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $syarat->update([
            'content' => $validated['content'],
        ]);

        toast('Data Syarat berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.syarat-layanan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Syarat $syarat)
    {
        $syarat = Syarat::firstOrFail();
        $syarat->delete();

        toast('Data Syarat berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('publikasi.syarat-layanan.index');
    }
}
