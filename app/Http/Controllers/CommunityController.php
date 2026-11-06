<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\User;
use App\Models\UserAchievement;
use App\Support\ExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class CommunityController extends Controller
{
    public function leaderboard(): View
    {
        $leaders = User::query()
            ->where('experience_points', '>', 0)
            ->orderByDesc('experience_points')
            ->orderBy('id')
            ->limit(50)
            ->get(['id', 'username', 'email', 'experience_points', 'name_color', 'profile_frame']);

        return view('community.leaderboard', [
            'leaders' => $leaders,
            'experience' => app(ExperienceService::class),
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $result = app(ExperienceService::class)->checkIn($request->user());

        return redirect()
            ->route('profile.edit', ['tab' => 'rewards'])
            ->with('checkin', $result);
    }

    public function achievements(Request $request): View
    {
        $service = app(ExperienceService::class);
        $service->syncAchievements($request->user());

        return view('community.achievements', [
            'achievements' => Achievement::query()->orderBy('id')->get(),
            'unlocked' => UserAchievement::where('user_id', $request->user()->id)
                ->pluck('unlocked_at', 'achievement_id'),
        ]);
    }

    public function leaderboardApi(): JsonResponse
    {
        $service = app(ExperienceService::class);
        $leaders = User::query()
            ->where('experience_points', '>', 0)
            ->orderByDesc('experience_points')
            ->orderBy('id')
            ->limit(50)
            ->get(['id', 'username', 'experience_points', 'name_color', 'profile_frame'])
            ->values()
            ->map(fn (User $user, int $index): array => [
                'rank' => $index + 1,
                'id' => $user->id,
                'username' => $user->username,
                'experience_points' => (int) $user->experience_points,
                'level' => $service->levelFor((int) $user->experience_points),
                'name_color' => $user->name_color,
                'profile_frame' => $user->profile_frame,
            ]);

        return response()->json(['data' => $leaders]);
    }

    public function achievementsApi(Request $request): JsonResponse
    {
        $service = app(ExperienceService::class);
        $service->syncAchievements($request->user());
        $unlocked = UserAchievement::where('user_id', $request->user()->id)
            ->pluck('unlocked_at', 'achievement_id');

        return response()->json([
            'data' => Achievement::query()->orderBy('id')->get()->map(fn (Achievement $achievement): array => [
                'code' => $achievement->code,
                'title' => $achievement->title,
                'description' => $achievement->description,
                'icon' => $achievement->icon,
                'points' => (int) $achievement->points,
                'unlocked' => $unlocked->has($achievement->id),
                'unlocked_at' => $unlocked->get($achievement->id),
            ]),
        ]);
    }
}
