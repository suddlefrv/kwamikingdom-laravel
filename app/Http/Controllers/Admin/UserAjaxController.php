<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAjaxController extends Controller
{
    public function refresh(Request $request)
    {
        // API key doğrulama (manuel check)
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
