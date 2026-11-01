<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EpisodeAjaxController extends Controller
{
    public function refresh(Request $request)
    {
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
