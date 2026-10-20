<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\AccountDevice;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('account.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'prefer' => 'required|in:tr,en',
            'gravatar' => 'required|in:gr,dc',
        ]);

        $user = Auth::user();
        if ($request->gravatar === 'dc' && !$user->discord_id) {
            return response()->json([
                'status' => false,
                'message' => __('account.flash.connect_discord_avatar'),
            ], 422);
        }
        $user->email = $request->email;
        $user->lang = $request->prefer;
        $user->avatar_api = $request->gravatar;
        $user->save();

        return response()->json(['status' => true, 'message' => getWord("success", "settings")]);
    }

    public function security(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();
        Auth::logoutOtherDevices($request->password);

        return redirect()->route('profile.edit', ['tab' => 'security'])
            ->with('success', __('account.flash.password_updated'));
    }

    public function registerDevice(Request $request)
    {
        $sessionId = $request->session()->getId();
        AccountDevice::updateOrCreate(
            ['session_id' => $sessionId],
            [
                'account_id' => $request->user()->id,
                'device_name' => Str::limit($request->userAgent() ?: 'Unknown browser', 120, ''),
                'ip_address' => $request->ip(),
                'last_seen_at' => now(),
            ]
        );

        return back()->with('security_success', __('account.flash.device_registered'));
    }

    public function securityQuestion(Request $request)
    {
        $data = $request->validate([
            'security_question' => ['required', 'string', 'max:255'],
            'security_answer' => ['required', 'string', 'min:2', 'max:255'],
            'current_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $user->security_question = $data['security_question'];
        $user->security_answer_hash = Hash::make(Str::lower(trim($data['security_answer'])));
        $user->save();

        return back()->with('security_success', __('account.flash.question_saved'));
    }

    public function enableTwoFactor(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'two_factor_code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        if (!$user->two_factor_secret || !$this->validTotp($user->two_factor_secret, $request->two_factor_code)) {
            return back()->withErrors(['two_factor_code' => __('account.flash.invalid_code')]);
        }

        $user->two_factor_enabled_at = now();
        $user->save();

        return back()->with('security_success', __('account.flash.two_factor_enabled'));
    }

    public function disableTwoFactor(Request $request)
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        $user = $request->user();
        $user->two_factor_secret = null;
        $user->two_factor_enabled_at = null;
        $user->save();

        return back()->with('security_success', __('account.flash.two_factor_disabled'));
    }

    public function revokeDevice(Request $request, AccountDevice $device)
    {
        abort_unless($device->account_id === $request->user()->id, 403);
        if ($device->session_id === $request->session()->getId()) {
            return back()->withErrors(['device' => __('account.flash.current_device')]);
        }

        app('session')->getHandler()->destroy($device->session_id);
        $device->delete();
        return back()->with('security_success', __('account.flash.device_removed'));
    }

    public function discordRedirect(Request $request)
    {
        return $this->beginDiscordOAuth($request, $request->user() ? 'bind' : 'login');
    }

    public function discordRegisterRedirect(Request $request)
    {
        abort_if($request->user(), 403, 'You are already signed in.');
        return $this->beginDiscordOAuth($request, 'register');
    }

    private function beginDiscordOAuth(Request $request, string $intent)
    {
        abort_if(!config('services.discord.client_id') || !config('services.discord.client_secret'), 503, 'Discord login is not configured.');
        $request->session()->put('discord_oauth_state', Str::random(40));
        $request->session()->put('discord_oauth_intent', $intent);
        return redirect('https://discord.com/oauth2/authorize?' . http_build_query([
            'client_id' => config('services.discord.client_id'),
            'redirect_uri' => config('services.discord.redirect'),
            'response_type' => 'code',
            'scope' => 'identify email',
            'state' => $request->session()->get('discord_oauth_state'),
        ]));
    }

    public function discordCallback(Request $request)
    {
        abort_unless($request->filled('code') && hash_equals(
            (string) $request->session()->pull('discord_oauth_state'),
            (string) $request->state
        ), 419);

        try {
            $token = $this->discordHttp()->asForm()->post('https://discord.com/api/oauth2/token', [
                'client_id' => config('services.discord.client_id'),
                'client_secret' => config('services.discord.client_secret'),
                'grant_type' => 'authorization_code',
                'code' => $request->code,
                'redirect_uri' => config('services.discord.redirect'),
            ])->throw()->json();
            $discord = $this->discordHttp()->withToken($token['access_token'])
                ->get('https://discord.com/api/users/@me')->throw()->json();
        } catch (RequestException $exception) {
            Log::error('Discord OAuth request failed.', [
                'status' => $exception->response?->status(),
                'message' => $exception->getMessage(),
            ]);
            return redirect()->route('login')->withErrors([
                'discord' => __('account.flash.discord_unavailable'),
            ]);
        }
        $intent = $request->session()->pull('discord_oauth_intent', 'login');
        $user = \App\Models\User::where('discord_id', $discord['id'])->first();

        if ($intent === 'bind' && $request->user()) {
            abort_if($user && $user->id !== $request->user()->id, 409, 'This Discord account is already linked.');
            $this->saveDiscordProfile($request->user(), $discord);
            return redirect()->route('profile.edit')->with('status', 'discord-linked');
        }

        if ($intent === 'register') {
            if ($user) {
                return redirect()->route('login')->withErrors([
                    'discord' => 'This Discord account is already linked. Please sign in instead.',
                ]);
            }

            abort_unless(!empty($discord['email']), 422, 'Discord did not provide an email address for registration.');
            abort_unless(!\App\Models\User::where('email', $discord['email'])->exists(), 409, 'An account with this email already exists. Please sign in instead.');

            $baseUsername = Str::of($discord['global_name'] ?? $discord['username'] ?? 'discord-user')
                ->ascii()
                ->lower()
                ->replaceMatches('/[^a-z0-9]+/', '-')
                ->trim('-')
                ->substr(0, 48)
                ->toString() ?: 'discord-user';
            $username = $baseUsername;
            $suffix = 1;
            while (\App\Models\User::where('username', $username)->exists()) {
                $username = $baseUsername . '-' . $suffix++;
            }

            $user = \App\Models\User::create([
                'username' => $username,
                'email' => $discord['email'],
                'password' => bcrypt(Str::random(64)),
            ]);
            $this->saveDiscordProfile($user, $discord);
            Auth::login($user, true);
            $request->session()->regenerate();
            return redirect()->route('profile.edit')->with('status', 'discord-registered');
        }

        abort_unless($user, 403, 'This Discord account is not linked to a Kwami Kingdom account.');
        $this->saveDiscordProfile($user, $discord);
        if ($user->two_factor_enabled_at) {
            $request->session()->put([
                'pending_two_factor_user' => $user->id,
                'pending_two_factor_remember' => true,
            ]);
            return redirect()->route('login.2fa.form');
        }
        Auth::login($user, true);
        $request->session()->regenerate();
        return redirect()->route('profile.edit');
    }

    public function discordUnlink(Request $request)
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        $user = $request->user();
        $user->discord_id = null;
        $user->discord_username = null;
        $user->discord_avatar = null;
        $user->save();
        return back()->with('status', 'discord-unlinked');
    }

    private function saveDiscordProfile($user, array $discord): void
    {
        $user->discord_id = $discord['id'];
        $user->discord_username = $discord['global_name'] ?? $discord['username'] ?? null;
        $user->discord_avatar = isset($discord['avatar'])
            ? 'https://cdn.discordapp.com/avatars/' . $discord['id'] . '/' . $discord['avatar'] . '.png'
            : null;
        $user->save();
    }

    private function discordHttp()
    {
        $caBundle = config('services.discord.ca_bundle');
        return Http::withOptions([
            'verify' => $caBundle && is_file($caBundle) ? $caBundle : true,
            'timeout' => 15,
            'connect_timeout' => 8,
        ]);
    }

    private function validTotp(string $secret, string $code): bool
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper($secret);
        $bits = '';
        foreach (str_split($secret) as $character) {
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
