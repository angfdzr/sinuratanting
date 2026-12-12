<?php

namespace App\Http\Controllers;

use App\Models\KategoriDasarHukum;
use Illuminate\Http\Request;

class KategoriDasarHukumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = KategoriDasarHukum::with('parent')
            ->withCount(['children', 'dokumen'])
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('parent_id')
            ->orderBy('nama_kategori')
            ->get();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('kategori-dasar-hukum.index', compact('kategoris'));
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
            'parent_id' => 'nullable|exists:kategori_dasar_hukums,id',
            'nama_kategori' => 'required|string|max:255',
        ]);

        KategoriDasarHukum::create($validated);

        toast('Kategori Dasar Hukum berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriDasarHukum $kategoriDasarHukum)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriDasarHukum $kategoriDasarHukum)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriDasarHukum::findOrFail($id);

        $validated = $request->validate([
            'parent_id' => [
                'nullable',
                'exists:kategori_dasar_hukums,id',
                function ($attribute, $value, $fail) use ($id) {
                    if ($value == $id) {
                        $fail('Kategori induk tidak boleh menjadi dirinya sendiri.');
                    }
                },
            ],
            'nama_kategori' => 'required|string|max:150',
        ]);

        $kategori->update($validated);

        toast('Kategori Dasar Hukum berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kategori = KategoriDasarHukum::findOrFail($id);

        if ($kategori->children()->exists()) {
            toast('Kategori tidak dapat dihapus karena memiliki sub-kategori', 'error')
                ->autoClose(3000)
                ->position('top-end');

            return redirect()->back();
        }

        if ($kategori->dokumen()->exists()) {
            toast('Kategori tidak dapat dihapus karena memiliki dokumen terkait', 'error')
                ->autoClose(3000)
                ->position('top-end');

            return redirect()->back();
        }

        $kategori->delete();

        toast('Kategori Dasar Hukum berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }
}
