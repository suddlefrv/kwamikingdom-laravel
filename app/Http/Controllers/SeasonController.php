<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeasonController extends Controller
{
    public function show($id)
    {
        $season = DB::table('seasons')
            ->where('id', $id)
            ->where('isspecial', 'false')
            ->first();

        if (!$season || $season->maintenance == 1) {
            return redirect('/404');
        }

        $episodes = DB::table('episodes')
            ->where('seasonid', $season->id)
            ->where('isclip', 'false')
            ->where('visible', true)
            ->orderByRaw('CAST(episode AS UNSIGNED)')
            ->get();

        return view('season.show', compact('season', 'episodes'));
    }
}
