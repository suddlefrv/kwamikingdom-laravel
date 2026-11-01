<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Episode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->permission < 2) {
            $comments = Comment::with('episode.season')
                ->orderBy('status')
                ->orderByDesc('id')
                ->get();

            return view('admin.comment-dashboard', compact('user', 'comments'));
        }

        $users = User::all();
        $episodes = Episode::all();
        $comments = Comment::all();
        $activeSince = now()->subMinutes(5);
        $activeVisitors = DB::table('active_visitors')
            ->where('last_seen_at', '>=', $activeSince)
            ->select('country_code', DB::raw('COUNT(*) as visitors'))
            ->groupBy('country_code')
            ->orderByDesc('visitors')
            ->get();

        return view('admin.dashboard', compact('user', 'users', 'episodes', 'comments', 'activeVisitors'));
    }
}
