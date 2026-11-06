<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\WatchedEpisode;
use App\Models\AccountDevice;
use App\Models\UserAchievement;
use App\Support\ExperienceService;
use Illuminate\Support\Str;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $experienceService = app(ExperienceService::class);
        $experienceService->checkIn($user);
        $experienceService->syncAchievements($user);
        if (!$user->two_factor_secret) {
            $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
            $user->two_factor_secret = collect(range(1, 20))
                ->map(fn () => $alphabet[random_int(0, strlen($alphabet) - 1)])
                ->implode('');
            $user->save();
        }
        AccountDevice::updateOrCreate(
            ['session_id' => $request->session()->getId()],
            [
                'account_id' => $user->id,
                'device_name' => Str::limit($request->userAgent() ?: 'Unknown browser', 120, ''),
                'ip_address' => $request->ip(),
                'last_seen_at' => now(),
            ]
        );
        $twoFactorQrCode = null;
        if (!$user->two_factor_enabled_at && $user->two_factor_secret) {
            $otpUri = 'otpauth://totp/' . rawurlencode('Kwami Kingdom:' . $user->username)
                . '?secret=' . $user->two_factor_secret
                . '&issuer=' . rawurlencode('Kwami Kingdom');
            $twoFactorQrCode = (new Builder(
                writer: new PngWriter(),
                data: $otpUri,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 220,
                margin: 10,
            ))->build()
                ->getDataUri();
        }

        return view('profile.edit', [
            'user' => $user,
            'commentCount' => Comment::where('email', $user->email)->count(),
            'likeCount' => CommentLike::where('user_id', $user->id)->count(),
            'watchedCount' => WatchedEpisode::where('user_id', $user->id)->count(),
            'watchedEpisodes' => WatchedEpisode::query()
                ->join('episodes', 'episodes.id', '=', 'watched_episodes.episode_id')
                ->leftJoin('seasons', 'seasons.id', '=', 'episodes.seasonid')
                ->where('watched_episodes.user_id', $user->id)
                ->select([
                    'watched_episodes.seconds',
                    'episodes.id',
                    'episodes.episode',
                    'episodes.heading',
                    'episodes.thumbnail',
                    'episodes.videosource',
                    'episodes.isspecial',
                    'seasons.id as season_id',
                    'seasons.seasonorj',
                ])
                ->orderByDesc('watched_episodes.id')
                ->limit(6)
                ->get(),
            'recentComments' => Comment::where('email', $user->email)
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'devices' => AccountDevice::where('account_id', $user->id)
                ->orderByDesc('last_seen_at')
                ->limit(8)
                ->get(),
            'twoFactorQrCode' => $twoFactorQrCode,
            'experience' => $experienceService->progress($user->fresh()),
            'achievements' => UserAchievement::query()
                ->with('achievement')
                ->where('user_id', $user->id)
                ->latest('unlocked_at')
                ->get(),
            'notifications' => $user->notifications()->latest()->limit(5)->get(),
            'nameColors' => ExperienceService::NAME_COLORS,
            'profileFrames' => ExperienceService::PROFILE_FRAMES,
            'profileTitles' => ExperienceService::PROFILE_TITLES,
            'profileBadges' => ExperienceService::PROFILE_BADGES,
            'profileThemes' => ExperienceService::PROFILE_THEMES,
        ]);
    }

    public function updateRewards(Request $request): RedirectResponse
    {
        $user = $request->user();
        $experience = app(ExperienceService::class);
        $data = $request->validate([
            'name_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'profile_frame' => ['nullable', 'string', 'in:' . implode(',', ExperienceService::PROFILE_FRAMES)],
            'profile_title' => ['nullable', 'string', 'in:' . implode(',', array_keys(ExperienceService::PROFILE_TITLES))],
            'profile_badge' => ['nullable', 'string', 'in:' . implode(',', array_keys(ExperienceService::PROFILE_BADGES))],
            'profile_theme' => ['nullable', 'string', 'in:' . implode(',', array_keys(ExperienceService::PROFILE_THEMES))],
        ]);

        $level = $experience->levelFor((int) $user->experience_points);

        if (array_key_exists('name_color', $data) && $level < ExperienceService::NAME_COLOR_LEVEL) {
            return Redirect::route('profile.edit', ['tab' => 'rewards'])
                ->withErrors(['name_color' => __('account.profile.name_color_locked')]);
        }

        $color = array_key_exists('name_color', $data) ? ($data['name_color'] ?? null) : $user->name_color;
        if ($color !== null && !in_array(strtolower($color), array_map('strtolower', ExperienceService::NAME_COLORS), true)) {
            return Redirect::route('profile.edit', ['tab' => 'rewards'])
                ->withErrors(['name_color' => __('account.profile.name_color_invalid')]);
        }

        $lockedRewards = [
            'profile_frame' => ['options' => array_fill_keys(ExperienceService::PROFILE_FRAMES, ExperienceService::PROFILE_FRAME_LEVEL), 'level' => ExperienceService::PROFILE_FRAME_LEVEL],
            'profile_title' => ['options' => array_map(fn (array $reward): int => $reward['level'], ExperienceService::PROFILE_TITLES)],
            'profile_badge' => ['options' => array_map(fn (array $reward): int => $reward['level'], ExperienceService::PROFILE_BADGES)],
            'profile_theme' => ['options' => array_map(fn (array $reward): int => $reward['level'], ExperienceService::PROFILE_THEMES)],
        ];

        foreach ($lockedRewards as $field => $reward) {
            $selected = $data[$field] ?? null;
            if ($selected !== null && $level < ($reward['options'][$selected] ?? PHP_INT_MAX)) {
                return Redirect::route('profile.edit', ['tab' => 'rewards'])
                    ->withErrors([$field => 'Bu ödülü kullanmak için gerekli seviyeye ulaşmalısın.']);
            }
        }

        $user->update([
            'name_color' => $color,
            'profile_frame' => array_key_exists('profile_frame', $data) ? ($data['profile_frame'] ?? null) : $user->profile_frame,
            'profile_title' => array_key_exists('profile_title', $data) ? ($data['profile_title'] ?? null) : $user->profile_title,
            'profile_badge' => array_key_exists('profile_badge', $data) ? ($data['profile_badge'] ?? null) : $user->profile_badge,
            'profile_theme' => array_key_exists('profile_theme', $data) ? ($data['profile_theme'] ?? null) : $user->profile_theme,
        ]);

        return Redirect::route('profile.edit', ['tab' => 'rewards'])
            ->with('status', 'rewards-updated');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
