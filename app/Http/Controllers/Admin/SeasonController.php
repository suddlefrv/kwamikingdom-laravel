<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Season;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function index()
    {
        $seasons = Season::withCount('episodes')
            ->orderByDesc('id')
            ->get();

        return view('admin.seasons.index', compact('seasons'));
    }

    public function create()
    {
        return view('admin.seasons.create');
    }

    public function edit($id)
    {
        $season = Season::findOrFail($id);

        return view('admin.seasons.edit', compact('season'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'seasonorj' => 'required|string|max:255',
            'isspecial' => 'required|in:true,false',
            'maintenance' => 'required|in:0,1',
            'thumb' => 'nullable|string|max:255',
        ]);

        Season::create($validated);
        forgetPublicContentCaches();

        return redirect()
            ->route('admin.seasons.index')
            ->with('success', 'Sezon başarıyla oluşturuldu.');
    }

    public function update(Request $request, $id)
    {
        $season = Season::findOrFail($id);

        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'seasonorj' => 'required|string|max:255',
            'isspecial' => 'required|in:true,false',
            'maintenance' => 'required|in:0,1',
            'thumb' => 'nullable|string|max:255',
        ]);

        $season->update($validated);
        forgetPublicContentCaches();

        return redirect()
            ->route('admin.seasons.index')
            ->with('success', 'Sezon başarıyla güncellendi.');
    }
}
