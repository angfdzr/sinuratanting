<?php

namespace App\Http\Controllers;

use App\Models\Pnbp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PnbpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pnbp = Pnbp::first();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('pnbp.index', compact('pnbp'));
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
        if (Pnbp::exists()) {
            toast('Data PNBP sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');
            return redirect()->back();
        }

        $validated = $request->validate([
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'file_name' => 'nullable|string'
        ]);

        $imagePath = $request->file('image') ? $request->file('image')->store('pnbp', 'public') : null;
        $filePath = $request->file('file') ? $request->file('file')->store('pnbp', 'public') : null;

        Pnbp::create([
            'content' => $validated['content'],
            'image' => $imagePath,
            'file' => $filePath,
            'file_name' => $validated['file_name']
        ]);

        toast('Data PNBP berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.pnbp.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pnbp $pnbp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pnbp $pnbp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pnbp $pnbp)
    {
        $pnbp = Pnbp::firstOrFail();

        $validated = $request->validate([
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'file_name' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($pnbp->image) {
                Storage::disk('public')->delete($pnbp->image);
            }
            $imagePath = $request->file('image')->store('pnbp', 'public');
            $pnbp->image = $imagePath;
        }

        if ($request->hasFile('file')) {
            // Delete the old file if it exists
            if ($pnbp->file) {
                Storage::disk('public')->delete($pnbp->file);
            }
            $filePath = $request->file('file')->store('pnbp', 'public');
            $pnbp->file = $filePath;
        }

        $pnbp->content = $validated['content'];
        $pnbp->file_name = $validated['file_name'];
        $pnbp->save();

        toast('Data PNBP berhasil diupdate', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.pnbp.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pnbp $pnbp)
    {
        $pnbp = Pnbp::firstOrFail();

        // Delete the associated image and file if they exist
        if ($pnbp->image) {
            Storage::disk('public')->delete($pnbp->image);
        }
        if ($pnbp->file) {
            Storage::disk('public')->delete($pnbp->file);
        }

        $pnbp->delete();

        toast('Data PNBP berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->route('pelayanan.pnbp.index');
    }
}
