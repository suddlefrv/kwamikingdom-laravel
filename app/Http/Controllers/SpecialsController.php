<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialsController extends Controller
{
    public function show()
    {

        $episodes = DB::table('episodes')
            ->where('isclip', 'false')
            ->where('visible', true)
            ->where('isspecial', 'true')
            ->orderByRaw('CAST(episode AS UNSIGNED)')
            ->get();

        foreach ($episodes as $episode) {
            $season = DB::table('seasons')
                ->where('id', $episode->seasonid)
                ->where('isspecial', 'true')
                ->first();

            $episode->season = $season;
        }

        return view('specials', compact('episodes'));
    }
}
