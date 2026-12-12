<?php

namespace App\Http\Controllers;

use App\Models\DokumenDasarHukum;
use App\Models\KategoriDasarHukum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenDasarHukumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dokumens = DokumenDasarHukum::with('kategori')
            ->orderBy('urutan')
            ->orderBy('judul')
            ->get();

        $kategoris = KategoriDasarHukum::orderBy('nama_kategori')
            ->get();

        confirmDelete(
            'Hapus Dokumen',
            'Apakah Anda yakin ingin menghapus dokumen ini?'
        );

        return view('dokumen-dasar-hukum.index', compact(
            'dokumens',
            'kategoris'
        ));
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
            'kategori_id' => 'required|exists:kategori_dasar_hukums,id',
            'judul' => 'required|string|max:255',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'penerbit' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:100000',
            'link_eksternal' => 'nullable|url|max:2048',
            'urutan' => 'nullable|integer|min:0',
        ]);

        // Dokumen harus memiliki file atau link eksternal.
        if (!$request->hasFile('file') && !$request->filled('link_eksternal')) {
            return redirect()->back()
                ->withErrors([
                    'file' => 'Dokumen harus memiliki file atau link eksternal.'
                ])
                ->withInput();
        }

        // Upload file jika tersedia.
        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('dasar-hukum', 'public');
        }

        DokumenDasarHukum::create($validated);

        toast('Dokumen Dasar Hukum berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(DokumenDasarHukum $dokumenDasarHukum)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DokumenDasarHukum $dokumenDasarHukum)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dokumen = DokumenDasarHukum::findOrFail($id);

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_dasar_hukums,id',
            'judul' => 'required|string|max:255',
            'nomor_dokumen' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'penerbit' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:100000',
            'link_eksternal' => 'nullable|url|max:2048',
            'urutan' => 'nullable|integer|min:0',
        ]);

        // Pastikan masih ada file atau link setelah proses update.
        $adaFile = $request->hasFile('file') || !empty($dokumen->file);
        $adaLink = $request->filled('link_eksternal');

        if (!$adaFile && !$adaLink) {
            return redirect()->back()
                ->withErrors([
                    'file' => 'Dokumen harus memiliki file atau link eksternal.'
                ])
                ->withInput();
        }

        $fileLama = $dokumen->file;

        // Jika pengguna mengunggah file baru.
        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('dasar-hukum', 'public');
        } else {
            // Pertahankan file lama jika tidak ada upload baru.
            unset($validated['file']);
        }

        $dokumen->update($validated);

        // Hapus file lama setelah file baru berhasil disimpan.
        if ($request->hasFile('file') && $fileLama) {
            Storage::disk('public')->delete($fileLama);
        }

        toast('Dokumen Dasar Hukum berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dokumen = DokumenDasarHukum::findOrFail($id);

        // Hapus file fisik jika tersedia.
        if ($dokumen->file) {
            Storage::disk('public')->delete($dokumen->file);
        }

        $dokumen->delete();

        toast('Dokumen Dasar Hukum berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }
}
