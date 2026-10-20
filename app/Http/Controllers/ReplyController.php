<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReplyController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'commentId' => 'required|integer|exists:comments,id',
            'reply' => 'required|string|max:1000',
        ]);
        if (!Auth::check()) {
            return response()->json([
                'status' => false,
                'message' => getWord("pleaselogin", "words")
            ]);
        }
        $reply = Reply::create([
            'reply' => $request->reply,
            'ownerid' => Auth::id(),
            'commentid' => $request->commentId,
            'date' => Carbon::now(),
        ]);
        $isStaff = User::find(Auth::id())->permission > 1;
        $username = User::find(Auth::id())->username;
        $mail = User::find(Auth::id())->email;
        return response()->json([
            'status' => true,
            'message' => getWord("sentreply", "words"),
            'data' => [
                'username' => $username,
                'avatar' => getAvatar($mail),
                'role' => $isStaff ? getWord("staff", "words") : getWord("user", "words"),
                'roleColor' => $isStaff ? 'red' : 'normal',
                'id' => $reply->id,
                'reply' => e($reply->reply),
                'ownerid' => $reply->ownerid,
                'isStaff' => $isStaff,
                'commentid' => $reply->commentid,
                'date' => $reply->date->diffForHumans(),
            ]
        ]);
    }

    public function fetch(Request $request)
    {
        $request->validate([
            'commentId' => 'required|integer|exists:comments,id',
        ]);

        $replies = Reply::where('commentid', $request->commentId)
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($reply) {
                return [
                    'id' => $reply->id,
                    'reply' => e($reply->reply),
                    'username' => optional($reply->user)->username ?? 'Bilinmeyen',
                    'avatar' => getAvatar($reply->user->email),
                    'isStaff' => optional($reply->user)->permission > 1 ?? false,
                    'roleText' => optional($reply->user)->permission > 1 ? getWord("staff", "words") : getWord("user", "words"),
                    'date' => Carbon::parse($reply->date)->diffForHumans(),
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $replies
        ]);
    }

}
