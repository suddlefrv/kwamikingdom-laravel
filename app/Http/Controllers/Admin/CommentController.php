<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function delete(Request $request)
    {
        $id = $request->input('id');
        if (!Auth::check() || Auth::user()->permission < 1) {
            return response()->json([
                'status' => false,
                'type' => 'alert',
                'message' => 'Not Permitted'
            ]);
        }

        if(Comment::find($id)){
            Comment::destroy($id);
            return response()->json([
                'status' => true,
                'type' => 'deletion'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'type' => 'deletion',
                'message' => 'Not Found'
            ]);
        }



    }

    public function index()
    {
        $comments = Comment::with('episode.season')
            ->orderBy('status')
            ->orderByDesc('id')
            ->get();
        return view('admin.comments.index', compact('comments'));
    }

    public function edit($id)
    {
        $comment = Comment::with(['episode.season', 'replies.user'])->findOrFail($id);

        return view('admin.comments.edit', compact('comment'));
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'status' => 'required|in:0,1',
            'sabitli' => 'nullable|boolean',
        ]);

        $comment->update([
            'content' => $validated['content'],
            'status' => (int) $validated['status'],
            'sabitli' => $request->boolean('sabitli'),
        ]);

        return redirect()
            ->route('admin.comments.edit', $comment->id)
            ->with('success', 'Yorum moderasyon ayarları güncellendi.');
    }
}
