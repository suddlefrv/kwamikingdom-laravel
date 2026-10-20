<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    public function twoFactor(): View|RedirectResponse
    {
        if (!session('pending_two_factor_user')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        // Kullanıcıyı username ile bul
        $user = User::where('username', $request->username)->first();

        if ($user) {
            $password = $request->password;

            // 1. Eğer bcrypt ise Hash::check ile doğrula
            if (Hash::needsRehash($user->password) === false && Hash::check($password, $user->password)) {
                if ($user->two_factor_enabled_at) {
                    $request->session()->put([
                        'pending_two_factor_user' => $user->id,
                        'pending_two_factor_remember' => $remember,
                    ]);
                    return response()->json(['status' => true, 'type' => 'two_factor', 'url' => route('login.2fa.form')]);
                }
                Auth::login($user, $remember);
                $request->session()->regenerate();

                return response()->json([
                    'status' => true,
                    'type' => 'redirect',
                    'url' => redirect()->intended(route('profile.edit'))->getTargetUrl(),
                ]);
            }

            // 2. Eğer md5 eşleşirse: Girişe izin ver + bcrypt ile güncelle
            if ($user->password === md5($password)) {
                $user->password = bcrypt($password);
                $user->save();

                if ($user->two_factor_enabled_at) {
                    $request->session()->put([
                        'pending_two_factor_user' => $user->id,
                        'pending_two_factor_remember' => $remember,
                    ]);
                    return response()->json(['status' => true, 'type' => 'two_factor', 'url' => route('login.2fa.form')]);
                }
                Auth::login($user, $remember);
                $request->session()->regenerate();

                return response()->json([
                    'status' => true,
                    'type' => 'redirect',
                    'url' => redirect()->intended(route('profile.edit'))->getTargetUrl(),
                ]);
            }

        }

        return response()->json([
            'status' => false,
            'message' => 'Kullanıcı adı veya şifre hatalı.',
        ]);
    }

    public function verifyTwoFactor(Request $request)
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $user = User::find($request->session()->get('pending_two_factor_user'));
        if (!$user || !$user->two_factor_enabled_at || !$this->validTotp($user->two_factor_secret, $request->code)) {
            if (!$request->expectsJson()) {
                return back()->withErrors(['code' => 'The verification code is invalid or has expired.']);
            }
            return response()->json(['status' => false, 'message' => 'The verification code is invalid or has expired.'], 422);
        }

        Auth::login($user, (bool) $request->session()->pull('pending_two_factor_remember', false));
        $request->session()->forget('pending_two_factor_user');
        $request->session()->regenerate();

        if (!$request->expectsJson()) {
            return redirect()->intended(route('profile.edit'));
        }

        return response()->json([
            'status' => true,
            'type' => 'redirect',
            'url' => redirect()->intended(route('profile.edit'))->getTargetUrl(),
        ]);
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
            if ($position === false) return false;
            $bits .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
        }
        $binary = '';
        foreach (str_split($bits, 8) as $chunk) {
            if (strlen($chunk) === 8) $binary .= chr(bindec($chunk));
        }
        $hash = hash_hmac('sha1', pack('N*', 0) . pack('N*', intdiv(time(), 30)), $binary, true);
        $offset = ord($hash[19]) & 0xf;
        $number = ((ord($hash[$offset]) & 0x7f) << 24)
            | ((ord($hash[$offset + 1]) & 0xff) << 16)
            | ((ord($hash[$offset + 2]) & 0xff) << 8)
            | (ord($hash[$offset + 3]) & 0xff);
        return hash_equals(str_pad((string) ($number % 1000000), 6, '0', STR_PAD_LEFT), $code);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
