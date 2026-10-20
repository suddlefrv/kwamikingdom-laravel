<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EpisodeAjaxController extends Controller
{
    public function refresh(Request $request)
    {
        if ($request->input('apikey') !== 'fd3e5b6e6ca5882aad0be46bd6c1a36583ccee44') {
            return response()->json([
                'status' => false,
                'type' => 'alert',
                'message' => 'Unauthorized'
            ]);
        }

        if (!Auth::check() || Auth::user()->permission < 1) {
            return response()->json([
                'status' => false,
                'type' => 'alert',
                'message' => 'Not Permitted'
            ]);
        }

        $episodes = DB::table('episodes')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $data = [];

        foreach ($episodes as $episode) {
            $season = DB::table('seasons')->where('id', $episode->seasonid)->first();
            if (!$season) continue;

            $heading = strip_tags($episode->heading);
            $seasonText = $episode->isspecial === 'true' ? $season->seasonorj : $season->seasonorj . '. Sezon';
            $statusText = $episode->isspecial === 'true'
                ? '<div class="main__table-text main__table-text--red">Özel Bölüm</div>'
                : '<div class="main__table-text main__table-text--green">Normal Bölüm</div>';

            $data[] = [
                'id' => $episode->id,
                'heading' => $heading,
                'season' => $seasonText,
                'status' => $statusText
            ];
        }

        return response()->json([
            'status' => true,
            'type' => 'insert',
            'array' => $data
        ]);
    }
}
