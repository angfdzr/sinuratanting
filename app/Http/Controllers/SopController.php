<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sop = Sop::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('sop.index', compact('sop'));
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
            'file_name' => 'required|string',
            'file' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $filePath = $request->file('file')->store('sop', 'public');

        Sop::create([
            'file_name' => $validated['file_name'],
            'file' => $filePath,
        ]);

        toast('SOP berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.sop.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sop $sop)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sop $sop)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $sop = Sop::findOrFail($id);

        $validated = $request->validate([
            'file_name' => 'required|string',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            // Delete the old file if it exists
            if ($sop->file) {
                Storage::disk('public')->delete($sop->file);
            }

            // Store the new file
            $filePath = $request->file('file')->store('sop', 'public');
            $sop->file = $filePath;
        }

        $sop->file_name = $validated['file_name'];
        $sop->save();

        toast('SOP berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.sop.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sop = Sop::findOrFail($id);

        // Hapus file dari storage jika tersedia
        if ($sop->file) {
            Storage::disk('public')->delete($sop->file);
        }

        // Hapus data dari database
        $sop->delete();

        toast('SOP berhasil dihapus.', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.sop.index');
    }
}
