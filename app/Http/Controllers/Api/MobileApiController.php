<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Episode;
use App\Models\HomepageScheduleItem;
use App\Models\Reply;
use App\Models\Season;
use App\Models\User;
use App\Models\WatchedEpisode;
use App\Mail\PendingCommentNotification;
use App\Support\CommentSpamGuard;
use App\Support\ExperienceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class MobileApiController extends Controller
{
    public function seasons()
    {
        return response()->json([
            'data' => Cache::remember('api.seasons', now()->addMinutes(5), fn () => Season::query()
                ->where('maintenance', 0)
                ->orderBy('seasonorj')
                ->get(['id', 'heading', 'description', 'seasonorj', 'isspecial', 'thumb'])),
        ]);
    }

    public function home()
    {
        return response()->json(Cache::remember('api.home', now()->addSeconds(30), function () {
            $latest = Episode::query()
                ->where('visible', true)
                ->where('isspecial', 'false')
                ->where('isclip', 'false')
                ->with('season:id,heading,seasonorj')
                ->latest('id')
                ->limit(6)
                ->get()
                ->map(fn (Episode $episode) => $this->episodePayload($episode));

            $specials = Episode::query()
                ->where('visible', true)
                ->where('isspecial', 'true')
                ->where('isclip', 'false')
                ->with('season:id,heading,seasonorj')
                ->orderByRaw('CAST(episode AS UNSIGNED)')
                ->limit(12)
                ->get()
                ->map(fn (Episode $episode) => $this->episodePayload($episode));

            return [
                'data' => [
                    'latest_episodes' => $latest,
                    'specials' => $specials,
                    'schedule' => $this->schedulePayload(),
                    'stats' => [
                        'seasons' => Season::where('isspecial', 'false')->where('maintenance', 0)->count(),
                        'episodes' => Episode::where('isspecial', 'false')->where('isclip', 'false')->where('visible', true)->count(),
                        'specials' => Episode::where('isspecial', 'true')->where('visible', true)->count(),
                    ],
                ],
            ];
        }));
    }

    public function episodes(Request $request)
    {
        $query = Episode::query()
            ->select([
                'id',
                'seasonid',
                'episode',
                'heading',
                'sypnosis',
                'releasedate',
                'isspecial',
                'isclip',
                'visible',
                'videosource',
                'captions',
            ])
            ->where('visible', true)
            ->where('isclip', 'false')
            ->with('season:id,heading,seasonorj');

        if ($request->filled('season_id')) {
            $query->where('seasonid', $request->integer('season_id'));
        }
        if ($request->filled('search')) {
            $query->where('heading', 'like', '%' . $request->string('search') . '%');
        }

        $episodes = $query->orderByDesc('releasedate')->paginate(min($request->integer('per_page', 24), 50));
        return response()->json($episodes);
    }

    public function episode(Episode $episode)
    {
        abort_unless($episode->visible, 404);
        $episode->load('season:id,heading,seasonorj');
        return response()->json(['data' => $this->episodePayload($episode)]);
    }

    public function season(Season $season)
    {
        abort_unless($season->maintenance == 0, 404);

        $season->load(['episodes' => fn ($query) => $query
            ->select([
                'id',
                'seasonid',
                'episode',
                'heading',
                'sypnosis',
                'releasedate',
                'isspecial',
                'isclip',
                'visible',
                'videosource',
                'captions',
            ])
            ->where('visible', true)
            ->where('isclip', 'false')
            ->orderByRaw('CAST(episode AS UNSIGNED)')]);

        return response()->json([
            'data' => [
                'id' => $season->id,
                'heading' => $season->heading,
                'description' => $season->description,
                'season_number' => $season->seasonorj,
                'thumbnail' => $season->thumb,
                'episodes' => $season->episodes->map(fn (Episode $episode) => $this->episodePayload($episode))->values(),
            ],
        ]);
    }

    public function specials()
    {
        return response()->json(Cache::remember('api.specials', now()->addMinutes(2), function () {
            $specials = Episode::query()
                ->where('visible', true)
                ->where('isspecial', 'true')
                ->where('isclip', 'false')
                ->with('season:id,heading,seasonorj')
                ->orderByRaw('CAST(episode AS UNSIGNED)')
                ->get()
                ->map(fn (Episode $episode) => $this->episodePayload($episode));

            return ['data' => $specials];
        }));
    }

    public function stream(Request $request, Episode $episode)
    {
        abort_unless($episode->visible, 404);

        $data = $request->validate([
            'region' => ['nullable', 'string', 'in:tr,en'],
        ]);
        $region = $data['region'] ?? 'tr';
        $season = $episode->season;

        abort_unless($season && filled($episode->videosource), 404);

        $url = $episode->isspecial === 'true'
            ? "https://kwamik.b-cdn.net/episodes/kwmkngdm/specials/{$episode->episode}/master.m3u8"
            : "https://kwamik.b-cdn.net/episodes/kwmkngdm/s{$season->seasonorj}/{$episode->videosource}/master.m3u8";

        return response()->json([
            'data' => [
                'episode_id' => $episode->id,
                'region' => $region,
                'url' => $url,
                'format' => 'application/vnd.apple.mpegurl',
            ],
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $data = $request->validate(['password' => ['required', 'string']]);
        $user = $request->user();

        if (!$user->checkPassword($data['password'])) {
            return response()->json(['message' => 'The password is incorrect.'], 422);
        }

        ApiToken::where('account_id', $user->id)->delete();
        $user->delete();

        return response()->json(['message' => 'Account deleted.']);
    }

    public function schedule()
    {
        return response()->json(Cache::remember('api.schedule', now()->addSeconds(30), fn () => [
            'data' => $this->schedulePayload(),
        ]));
    }

    public function comments(Request $request, Episode $episode)
    {
        abort_unless($episode->visible, 404);

        $query = Comment::query()
            ->where('episodeid', $episode->id)
            ->where('status', 1)
            ->with(['author:id,username,email,permission,experience_points,name_color,profile_frame,profile_title,profile_badge,profile_theme'])
            ->withCount(['likes', 'replies'])
            ->orderByDesc('sabitli')
            ->orderByDesc('created');

        if ($request->user()) {
            $query->with(['likes' => fn ($likes) => $likes->where('user_id', $request->user()->id)]);
        }

        $comments = $query
            ->paginate(min(max($request->integer('per_page', 20), 1), 50))
            ->through(fn (Comment $comment) => $this->commentPayload($comment));

        return response()->json($comments);
    }

    public function storeComment(Request $request, Episode $episode)
    {
        abort_unless($episode->visible, 404);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);
        abort_unless(!CommentSpamGuard::isSpam($data['message']), 422, 'Comment rejected by spam filter.');

        $user = $request->user();
        $comment = Comment::create([
            'user_id' => $user->id,
            'name' => $user->username,
            'email' => $user->email,
            'episodeid' => $episode->id,
            'content' => $data['message'],
            'status' => 0,
            'sabitli' => false,
            'created' => now(),
        ]);

        $this->notifyAdmins($comment);

        $comment->load('author:id,username,email,permission,experience_points,name_color,profile_frame,profile_title,profile_badge,profile_theme')->loadCount(['likes', 'replies']);

        return response()->json([
            'message' => 'Comment submitted and is awaiting moderation.',
            'data' => $this->commentPayload($comment),
        ], 201);
    }

    public function toggleCommentLike(Request $request, Comment $comment)
    {
        abort_unless($comment->status === 1, 404);

        $like = CommentLike::query()
            ->where('comment_id', $comment->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($like) {
            $like->delete();
            if ($comment->author && $comment->author->id !== $request->user()->id) {
                app(ExperienceService::class)->revoke(
                    $comment->author,
                    ExperienceService::COMMENT_LIKE_RECEIVED,
                    $like->id
                );
            }
            $liked = false;
        } else {
            $like = CommentLike::create([
                'comment_id' => $comment->id,
                'user_id' => $request->user()->id,
            ]);
            if ($comment->author && $comment->author->id !== $request->user()->id) {
                app(ExperienceService::class)->award(
                    $comment->author,
                    ExperienceService::COMMENT_LIKE_RECEIVED,
                    $like->id,
                    2
                );
            }
            $liked = true;
        }

        return response()->json([
            'data' => [
                'comment_id' => $comment->id,
                'liked' => $liked,
                'count' => $comment->likes()->count(),
            ],
        ]);
    }

    public function replies(Request $request, Comment $comment)
    {
        abort_unless($comment->status === 1, 404);

        $replies = Reply::query()
            ->where('commentid', $comment->id)
            ->with('user:id,username,email,permission,experience_points,name_color,profile_frame,profile_title,profile_badge,profile_theme')
            ->orderBy('date')
            ->paginate(min(max($request->integer('per_page', 30), 1), 50))
            ->through(fn (Reply $reply) => $this->replyPayload($reply));

        return response()->json($replies);
    }

    public function storeReply(Request $request, Comment $comment)
    {
        abort_unless($comment->status === 1, 404);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $reply = Reply::create([
            'reply' => $data['message'],
            'ownerid' => $request->user()->id,
            'commentid' => $comment->id,
            'date' => now(),
        ]);
        $reply->load('user:id,username,email,permission');

        return response()->json([
            'data' => $this->replyPayload($reply),
        ], 201);
    }

    public function translations()
    {
        $languages = Cache::remember('api.translations', now()->addHour(), fn () => collect(File::directories(resource_path('lang')))
            ->map(fn (string $directory) => basename($directory))
            ->sort()
            ->values());

        return response()->json([
            'source_locale' => 'en',
            'languages' => $languages,
        ]);
    }

    public function legal(Request $request, string $page)
    {
        abort_unless(in_array($page, ['privacy', 'terms'], true), 404);
        $locale = $request->string('locale', 'en')->toString();
        if (in_array($locale, ['ar', 'de', 'en', 'es', 'fr', 'id', 'it', 'pl', 'pt', 'ru', 'tr'], true)) {
            app()->setLocale($locale);
        }
        return response()->json([
            'type' => $page,
            'content' => trans('legal.' . $page),
        ]);
    }

    public function credits()
    {
        return response()->json([
            'project' => 'Kwami Kingdom',
            'creator' => 'suddlefrv',
            'rights_holders' => [
                'ZAG', 'Method Animation', 'On Entertainment', 'Toei Animation',
                'SAMG Animation', 'Disney', 'Globosat', 'SK Broadband',
                'AB International', 'Grupo Globo', 'De Agostini Editor S.p.A',
            ],
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(['data' => $this->userPayload($request->user())]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:accounts,email,' . $request->user()->id],
            'language' => ['required', 'string', 'in:ar,de,en,es,fr,id,it,pl,pt,ru,tr'],
            'avatar_api' => ['required', 'in:gr,dc'],
        ]);

        $user = $request->user();
        if ($data['avatar_api'] === 'dc' && !$user->discord_id) {
            return response()->json([
                'message' => 'Connect a Discord account before selecting the Discord avatar.',
            ], 422);
        }

        $user->email = strtolower($data['email']);
        $user->lang = $data['language'];
        $user->avatar_api = $data['avatar_api'];
        $user->save();

        return response()->json(['data' => $this->userPayload($user->fresh())]);
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required', 'string', 'min:8', 'confirmed',
                'different:current_password',
                'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ]);

        $user = $request->user();
        if (!$user->checkPassword($data['current_password'])) {
            return response()->json(['message' => 'The current password is incorrect.'], 422);
        }

        $user->password = Hash::make($data['password']);
        $user->save();

        ApiToken::where('account_id', $user->id)
            ->where('id', '!=', $request->attributes->get('api_token')->id)
            ->delete();

        return response()->json(['message' => 'Password updated. Other mobile sessions were revoked.']);
    }

    public function security(Request $request)
    {
        return response()->json([
            'data' => [
                'two_factor_enabled' => (bool) $request->user()->two_factor_enabled_at,
                'security_question_configured' => (bool) $request->user()->security_question,
                'mobile_sessions' => ApiToken::where('account_id', $request->user()->id)
                    ->orderByDesc('last_used_at')
                    ->get(['id', 'name', 'last_used_at', 'expires_at'])
                    ->map(fn (ApiToken $token) => [
                        'id' => $token->id,
                        'name' => $token->name,
                        'last_used_at' => optional($token->last_used_at)->toIso8601String(),
                        'expires_at' => optional($token->expires_at)->toIso8601String(),
                        'current' => $token->id === $request->attributes->get('api_token')->id,
                    ]),
            ],
        ]);
    }

    public function twoFactorSetup(Request $request)
    {
        $user = $request->user();
        if (!$user->two_factor_secret) {
            $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
            $user->two_factor_secret = collect(range(1, 20))
                ->map(fn () => $alphabet[random_int(0, strlen($alphabet) - 1)])
                ->implode('');
            $user->save();
        }

        return response()->json([
            'data' => [
                'secret' => $user->two_factor_secret,
                'issuer' => 'Kwami Kingdom',
                'account' => $user->username,
                'otpauth_uri' => $this->twoFactorUri($user),
                'enabled' => (bool) $user->two_factor_enabled_at,
            ],
        ]);
    }

    public function enableTwoFactor(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);
        $user = $request->user();

        if (!$user->checkPassword($data['current_password'])) {
            return response()->json(['message' => 'The current password is incorrect.'], 422);
        }
        if (!$user->two_factor_secret || !$this->validTotp($user->two_factor_secret, $data['code'])) {
            return response()->json(['message' => 'The two-factor code is invalid.'], 422);
        }

        $user->two_factor_enabled_at = now();
        $user->save();

        return response()->json(['data' => ['two_factor_enabled' => true]]);
    }

    public function disableTwoFactor(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
        ]);
        $user = $request->user();

        if (!$user->checkPassword($data['current_password'])) {
            return response()->json(['message' => 'The current password is incorrect.'], 422);
        }

        $user->two_factor_secret = null;
        $user->two_factor_enabled_at = null;
        $user->save();

        return response()->json(['data' => ['two_factor_enabled' => false]]);
    }

    public function updateSecurityQuestion(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'min:2', 'max:255'],
            'current_password' => ['required', 'string'],
        ]);
        $user = $request->user();

        if (!$user->checkPassword($data['current_password'])) {
            return response()->json(['message' => 'The current password is incorrect.'], 422);
        }

        $user->security_question = $data['question'];
        $user->security_answer_hash = Hash::make(Str::lower(trim($data['answer'])));
        $user->save();

        return response()->json(['message' => 'Security question updated.']);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'two_factor_code' => ['nullable', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $user = User::where('username', $data['username'])->first();
        if (!$user || !$user->checkPassword($data['password'])) {
            return response()->json(['message' => 'The provided credentials are incorrect.'], 422);
        }
        if ($user->two_factor_enabled_at && (!$data['two_factor_code'] || !$this->validTotp($user->two_factor_secret, $data['two_factor_code']))) {
            return response()->json([
                'message' => 'A valid two-factor code is required.',
                'two_factor_required' => true,
            ], 422);
        }

        return response()->json($this->issueToken($user, $data['device_name'] ?? 'mobile'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:accounts'],
            'email' => ['required', 'email', 'max:255', 'unique:accounts'],
            'password' => ['required', 'string', 'min:8'],
            'policy' => ['required', 'accepted'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
        ]);

        return response()->json($this->issueToken($user, $data['device_name'] ?? 'mobile'), 201);
    }

    public function logout(Request $request)
    {
        $request->attributes->get('api_token')?->delete();
        return response()->json(['message' => 'Signed out successfully.']);
    }

    public function updateProgress(Request $request)
    {
        $data = $request->validate([
            'episode_id' => ['required', 'integer', 'exists:episodes,id'],
            'seconds' => ['required', 'integer', 'min:0'],
        ]);

        $progress = WatchedEpisode::updateOrCreate(
            ['user_id' => $request->user()->id, 'episode_id' => $data['episode_id']],
            ['seconds' => $data['seconds']]
        );

        return response()->json(['data' => $progress]);
    }

    public function progress(Request $request)
    {
        return response()->json([
            'data' => WatchedEpisode::where('user_id', $request->user()->id)
                ->orderByDesc('updated_at')
                ->get(['episode_id', 'seconds', 'updated_at']),
        ]);
    }

    public function revokeOtherTokens(Request $request)
    {
        ApiToken::where('account_id', $request->user()->id)
            ->where('id', '!=', $request->attributes->get('api_token')->id)
            ->delete();
        return response()->json(['message' => 'Other mobile sessions were revoked.']);
    }

    private function episodePayload(Episode $episode): array
    {
        $season = $episode->season;
        $isSpecial = $episode->isspecial === 'true';
        $basePath = $season
            ? "episodes/{$season->seasonorj}{$episode->episode}/{$season->seasonorj}{$episode->episode}.png"
            : 'img/fav.png';
        $smallPath = $season
            ? "episodes/{$season->seasonorj}{$episode->episode}/{$season->seasonorj}{$episode->episode}-min.png"
            : 'img/fav.png';

        return [
            'id' => $episode->id,
            'season_id' => $episode->seasonid,
            'episode' => $episode->episode,
            'heading' => $episode->heading,
            'title' => strip_tags($episode->heading ?? ''),
            'description' => $episode->sypnosis,
            'release_at' => $episode->releasedate,
            'thumbnail' => $isSpecial
                ? optimizedAsset("episodes/specials/{$episode->episode}.png")
                : optimizedAsset($basePath),
            'thumbnail_small' => $isSpecial
                ? optimizedAsset("episodes/specials/{$episode->episode}.png")
                : optimizedAsset($smallPath),
            'is_special' => $isSpecial,
            'captions' => $episode->captions,
            'watch' => [
                'season_id' => $episode->seasonid,
                'episode_id' => $episode->id,
                'video_source' => $episode->videosource,
            ],
            'season' => $season ? [
                'id' => $season->id,
                'title' => $season->heading,
                'number' => $season->seasonorj,
            ] : null,
        ];
    }

    private function schedulePayload()
    {
        $today = now()->startOfDay();
        $episodes = Episode::query()
            ->whereNotNull('releasedate')
            ->where('releasedate', '!=', '')
            ->whereBetween('releasedate', [$today->copy()->subDays(3), $today->copy()->addDays(30)])
            ->where('visible', true)
            ->with('season:id,heading,seasonorj')
            ->orderBy('releasedate')
            ->get()
            ->map(fn (Episode $episode) => array_merge(
                $this->episodePayload($episode),
                ['type' => 'episode', 'featured' => false]
            ));

        $manual = HomepageScheduleItem::query()
            ->where('is_active', true)
            ->where('release_at', '>=', $today->copy()->subDays(3))
            ->orderBy('release_at')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (HomepageScheduleItem $item) => [
                'id' => 'manual-' . $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'release_at' => $item->release_at?->toIso8601String(),
                'type' => $item->type,
                'link_url' => $item->link_url,
                'thumbnail' => $item->image_url ?: asset('img/fav.png'),
                'featured' => (bool) $item->is_featured,
                'is_manual' => true,
            ]);

        return $episodes->concat($manual)
            ->sortBy('release_at')
            ->values();
    }

    private function issueToken(User $user, string $deviceName): array
    {
        $plainToken = Str::random(80);
        ApiToken::create([
            'account_id' => $user->id,
            'name' => $deviceName,
            'token' => hash('sha256', $plainToken),
            'expires_at' => now()->addMonths(6),
        ]);

        return [
            'token_type' => 'Bearer',
            'access_token' => $plainToken,
            'expires_at' => now()->addMonths(6)->toIso8601String(),
            'user' => $this->userPayload($user),
        ];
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

    private function commentPayload(Comment $comment): array
    {
        // Legacy comments may not have user_id; resolve those by their email.
        $author = $comment->author ?: $comment->getUserAttribute();
        $liked = $comment->relationLoaded('likes') && $comment->likes->isNotEmpty();

        return [
            'id' => $comment->id,
            'episode_id' => $comment->episodeid,
            'content' => $comment->content,
            'created_at' => $comment->created ? Carbon::parse($comment->created)->toIso8601String() : null,
            'created_human' => $comment->created ? Carbon::parse($comment->created)->diffForHumans() : null,
            'featured' => (bool) $comment->sabitli,
            'likes_count' => (int) ($comment->likes_count ?? $comment->likes()->count()),
            'liked' => $liked,
            'replies_count' => (int) ($comment->replies_count ?? $comment->replies()->count()),
            'author' => $author ? [
                'id' => $author->id,
                'username' => $author->username,
                'avatar' => getAvatar($author->email),
                'is_staff' => $author->permission > 1,
                'level' => app(ExperienceService::class)->levelFor((int) $author->experience_points),
                'name_color' => $author->name_color,
                'profile_frame' => $author->profile_frame,
                'profile_title' => $author->profile_title,
                'profile_badge' => $author->profile_badge,
                'profile_theme' => $author->profile_theme,
                'reward_badge' => app(ExperienceService::class)->commentRewardForUser($author),
            ] : [
                'id' => $comment->user_id,
                'username' => $comment->name ?: 'User',
                'avatar' => getAvatar($comment->email),
                'is_staff' => false,
                'level' => 1,
                'name_color' => null,
            ],
        ];
    }

    private function replyPayload(Reply $reply): array
    {
        $author = $reply->user;

        return [
            'id' => $reply->id,
            'comment_id' => $reply->commentid,
            'content' => $reply->reply,
            'created_at' => $reply->date ? Carbon::parse($reply->date)->toIso8601String() : null,
            'created_human' => $reply->date ? Carbon::parse($reply->date)->diffForHumans() : null,
            'author' => $author ? [
                'id' => $author->id,
                'username' => $author->username,
                'avatar' => getAvatar($author->email),
                'is_staff' => $author->permission > 1,
            ] : null,
        ];
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'language' => $user->lang,
            'avatar' => getAvatar($user->email),
            'experience_points' => (int) $user->experience_points,
            'level' => app(ExperienceService::class)->levelFor((int) $user->experience_points),
            'name_color' => $user->name_color,
            'profile_frame' => $user->profile_frame,
            'profile_title' => $user->profile_title,
            'profile_badge' => $user->profile_badge,
            'profile_theme' => $user->profile_theme,
            'name_color_unlocked' => app(ExperienceService::class)->levelFor((int) $user->experience_points) >= ExperienceService::NAME_COLOR_LEVEL,
            'rewards' => app(ExperienceService::class)->progress($user)['rewards'],
            'discord_connected' => (bool) $user->discord_id,
            'two_factor_enabled' => (bool) $user->two_factor_enabled_at,
        ];
    }

    private function twoFactorUri(User $user): string
    {
        return 'otpauth://totp/' . rawurlencode('Kwami Kingdom:' . $user->username)
            . '?secret=' . $user->two_factor_secret
            . '&issuer=' . rawurlencode('Kwami Kingdom');
    }

    private function validTotp(?string $secret, string $code): bool
    {
        if (!$secret) {
            return false;
        }
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        foreach (str_split(strtoupper($secret)) as $character) {
            $position = strpos($alphabet, $character);
            if ($position === false) {
                return false;
            }
            $bits .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
        }
        $binary = '';
        foreach (str_split($bits, 8) as $chunk) {
            if (strlen($chunk) === 8) {
                $binary .= chr(bindec($chunk));
            }
        }
        $counter = pack('N*', 0) . pack('N*', intdiv(time(), 30));
        $hash = hash_hmac('sha1', $counter, $binary, true);
        $offset = ord($hash[19]) & 0xf;
        $number = ((ord($hash[$offset]) & 0x7f) << 24)
            | ((ord($hash[$offset + 1]) & 0xff) << 16)
            | ((ord($hash[$offset + 2]) & 0xff) << 8)
            | (ord($hash[$offset + 3]) & 0xff);

        return hash_equals(str_pad((string) ($number % 1000000), 6, '0', STR_PAD_LEFT), $code);
    }
}
