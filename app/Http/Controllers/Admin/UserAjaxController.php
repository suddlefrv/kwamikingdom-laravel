<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAjaxController extends Controller
{
    public function refresh(Request $request)
    {
        $latest = DB::table('accounts')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'username', 'email', 'created']);

        return response()->json([
            'status' => true,
            'type' => 'insert',
            'array' => $latest
        ]);
    }
}
