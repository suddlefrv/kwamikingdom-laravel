<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Coderflex\LaravelTurnstile\Facades\LaravelTurnstile;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Mail\PendingCommentNotification;
use App\Support\CommentSpamGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $response = LaravelTurnstile::validate();


        if ($response['success']) { // will return boolean
            $request->validate([
                'episode_id' => 'required|exists:episodes,id',
                'message' => 'required|string|max:500'
            ]);

            $message = trim($request->string('message')->toString());
            if (CommentSpamGuard::isSpam($message)) {
                return back()
                    ->withInput()
                    ->withErrors(['message' => 'Yorumunuz spam filtresine takıldı. Link veya tekrarlayan içerik kullanmadan tekrar deneyin.']);
            }

            $email = User::find(Auth::id())->email;

            $comment = Comment::create([
                'user_id' => Auth::id(),
                'email' => $email,
                'episodeid' => $request->episode_id,
                'content' => $message,
                'status' => 0,
            ]);

            $this->notifyAdmins($comment);

            return back()->with('comment_success', __('messages.words.sentreply'));
        } else {
            return back()->with('comment_success', json_encode($response));
        }

    }

    private function notifyAdmins(Comment $comment): void
    {
        $recipients = User::query()
            ->where('permission', '>', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('email')
            ->unique()
            ->values()
            ->all();

        if ($recipients !== []) {
            Mail::to($recipients)->send(new PendingCommentNotification($comment));
        }
    }

    public function like(Request $request, int $commentId)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Giriş yapmalısın.'], 401);
        }

        $comment = Comment::findOrFail($commentId);
        $like = CommentLike::where('comment_id', $comment->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            CommentLike::query()->insert([
                'comment_id' => $comment->id,
                'user_id' => Auth::id(),
            ]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'count' => $comment->likes()->count(),
        ]);
    }

}
