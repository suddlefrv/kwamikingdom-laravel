<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Episode;
use App\Models\Season;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    public function index()
    {
        $episodes = Episode::with('season')->orderByDesc('id')->get();
        return view('admin.episodes.index', compact('episodes'));
    }
    //

    public function create()
    {
        $seasons = \App\Models\Season::orderBy('id', 'desc')->get();
        return view('admin.episodes.create', compact('seasons'));
    }

    public function edit($id)
    {
        $episode = Episode::findOrFail($id);
        $seasons = Season::all();
        return view('admin.episodes.edit', compact('episode', 'seasons'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'seasonid' => 'required|integer|exists:seasons,id',
            'heading' => 'required|string|max:255',
            'episode' => 'required|integer',
            'videosource' => 'required|string',
            'releasedate' => 'nullable|date',
            'episodelong' => 'nullable|string',
            'sypnosis' => 'nullable|string|max:5000',
            'isspecial' => 'required|in:true,false',
            'thumbnail' => 'nullable|string',
        ]);

        $episode = Episode::findOrFail($id);
        $episode->update($request->only([
            'seasonid', 'heading', 'episode', 'videosource',
            'releasedate', 'episodelong', 'isspecial', 'thumbnail', 'sypnosis'
        ]));
        forgetPublicContentCaches();

        return redirect()->route('admin.episodes.edit', $episode->id)
            ->with('success', 'Bölüm başarıyla güncellendi.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'seasonid' => 'required|exists:seasons,id',
            'episode' => 'required|integer',
            'heading' => 'required|string|max:255',
            'videosource' => 'required|string|max:255',
            'isspecial' => 'required|in:true,false',
            'releasedate' => 'nullable|date',
            'episodelong' => 'nullable|string|max:50',
            'sypnosis' => 'nullable|string|max:5000',
            'thumbnail' => 'nullable|string|max:255'
        ]);

        \App\Models\Episode::create([
            'seasonid' => $request->seasonid,
            'episode' => $request->episode,
            'heading' => $request->heading,
            'videosource' => $request->videosource,
            'isspecial' => $request->isspecial,
            'releasedate' => $request->releasedate,
            'episodelong' => $request->episodelong,
            'sypnosis' => $request->sypnosis,
            'thumbnail' => $request->thumbnail
        ]);
        forgetPublicContentCaches();

        return redirect()->route('admin.episodes.index')->with('success', 'Bölüm başarıyla eklendi.');
    }

    public function destroy($id)
    {
        $episode = Episode::findOrFail($id);
        $episode->delete();
        forgetPublicContentCaches();

        return redirect()
            ->route('admin.episodes.index')
            ->with('success', 'Bölüm başarıyla silindi.');
    }

}
