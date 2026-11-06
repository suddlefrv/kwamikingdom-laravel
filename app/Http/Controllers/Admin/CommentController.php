<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentModerationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\ExperienceService;

class CommentController extends Controller
{
    public function delete(Request $request)
    {
        $id = $request->input('id');
        $comment = Comment::find($id);
        if ($comment) {
            $comment->delete();
            if ($comment->author) {
                app(ExperienceService::class)->revoke(
                    $comment->author,
                    ExperienceService::COMMENT_APPROVED,
                    $comment->id
                );
            }
            $this->log($comment->id, 'deleted', [
                'content' => $comment->content,
                'status' => $comment->status,
            ]);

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

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|in:0,1',
            'author' => 'nullable|string|max:120',
            'episode_id' => 'nullable|integer|min:1',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
        ]);

        $comments = Comment::with('episode.season')
            ->when(isset($filters['status']), fn ($query) => $query->where('status', (int) $filters['status']))
            ->when(isset($filters['author']), function ($query) use ($filters) {
                $author = trim($filters['author']);
                $query->where(function ($query) use ($author) {
                    $query->where('name', 'like', "%{$author}%")
                        ->orWhere('email', 'like', "%{$author}%");
                });
            })
            ->when(isset($filters['episode_id']), fn ($query) => $query->where('episodeid', $filters['episode_id']))
            ->when(isset($filters['from']), fn ($query) => $query->whereDate('created', '>=', $filters['from']))
            ->when(isset($filters['to']), fn ($query) => $query->whereDate('created', '<=', $filters['to']))
            ->orderBy('status')
            ->orderByDesc('id')
            ->get();

        return view('admin.comments.index', [
            'comments' => $comments,
            'filters' => $filters,
        ]);
    }

    public function trash()
    {
        $comments = Comment::onlyTrashed()
            ->with('episode.season')
            ->latest('deleted_at')
            ->get();

        return view('admin.comments.trash', compact('comments'));
    }

    public function restore(int $id)
    {
        $comment = Comment::onlyTrashed()->findOrFail($id);
        $comment->restore();
        if ($comment->status === 1 && $comment->author) {
            app(ExperienceService::class)->award(
                $comment->author,
                ExperienceService::COMMENT_APPROVED,
                $comment->id,
                10
            );
        }

        $this->log($comment->id, 'restored');

        return redirect()
            ->route('admin.comments.trash')
            ->with('success', 'Yorum geri yüklendi.');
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

        $changes = [
            'content' => [$comment->content, $validated['content']],
            'status' => [(int) $comment->status, (int) $validated['status']],
            'sabitli' => [(bool) $comment->sabitli, $request->boolean('sabitli')],
        ];

        $comment->update([
            'content' => $validated['content'],
            'status' => (int) $validated['status'],
            'sabitli' => $request->boolean('sabitli'),
        ]);

        if ($comment->author && (int) $changes['status'][0] !== (int) $changes['status'][1]) {
            $experience = app(ExperienceService::class);
            if ((int) $changes['status'][1] === 1) {
                $experience->award($comment->author, ExperienceService::COMMENT_APPROVED, $comment->id, 10);
            } else {
                $experience->revoke($comment->author, ExperienceService::COMMENT_APPROVED, $comment->id);
            }
        }

        $this->log($comment->id, 'updated', array_filter($changes, static fn (array $change): bool => $change[0] !== $change[1]));

        return redirect()
            ->route('admin.comments.edit', $comment->id)
            ->with('success', 'Yorum moderasyon ayarları güncellendi.');
    }

    private function log(int $commentId, string $action, array $changes = []): void
    {
        CommentModerationLog::create([
            'comment_id' => $commentId,
            'actor_id' => Auth::id(),
            'action' => $action,
            'changes' => $changes ?: null,
        ]);
    }
}
