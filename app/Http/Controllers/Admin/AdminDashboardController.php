<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Episode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = User::find(Auth::id())->first();
        $users = User::all();
        $episodes = Episode::all();
        $comments = Comment::all();
        return view('admin.dashboard', compact('user', 'users', 'episodes', 'comments'));
    }
}
