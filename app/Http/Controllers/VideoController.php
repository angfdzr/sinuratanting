<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $video = Video::first();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('video.index', compact('video'));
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
        if (Video::exists()) {
            toast('Data Video sudah ada, silahkan update data yang ada', 'error')
                ->autoClose(3000)
                ->position('top-end');

            return redirect()->back();
        }

        $validated = $request->validate([
            'main_video' => 'required|file|mimes:mp4,avi,mov|max:102400',
            'second_video' => 'required|file|mimes:mp4,avi,mov|max:102400',
        ]);

        $validated['main_video'] = $request->file('main_video')
            ->store('videos', 'public');

        $validated['second_video'] = $request->file('second_video')
            ->store('videos', 'public');

        Video::create($validated);

        toast('Data Video berhasil ditambahkan', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Video $video)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $video = Video::firstOrFail();

        $validated = $request->validate([
            'main_video' => 'nullable|file|mimes:mp4,avi,mov|max:102400',
            'second_video' => 'nullable|file|mimes:mp4,avi,mov|max:102400',
        ]);

        if ($request->hasFile('main_video')) {
            $fileLama = $video->main_video;

            $validated['main_video'] = $request->file('main_video')
                ->store('videos', 'public');

            if ($fileLama) {
                Storage::disk('public')->delete($fileLama);
            }
        }

        if ($request->hasFile('second_video')) {
            $fileLama = $video->second_video;

            $validated['second_video'] = $request->file('second_video')
                ->store('videos', 'public');

            if ($fileLama) {
                Storage::disk('public')->delete($fileLama);
            }
        }

        $video->update($validated);

        toast('Data Video berhasil diperbarui', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $video = Video::firstOrFail();

        if ($video->main_video) {
            Storage::disk('public')->delete($video->main_video);
        }

        if ($video->second_video) {
            Storage::disk('public')->delete($video->second_video);
        }

        $video->delete();

        toast('Data Video berhasil dihapus', 'success')
            ->autoClose(3000)
            ->position('top-end');

        return redirect()->back();
    }
}
