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
        ]);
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
