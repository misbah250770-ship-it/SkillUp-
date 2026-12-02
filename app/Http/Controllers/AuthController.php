<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => app()->getLocale() === 'en'
                ? 'Invalid email or password.'
                : 'Email atau kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'avatar' => 'avatar-' . random_int(1, 5),
        ]);
        $user->role = 'student';
        $user->xp = 50;
        $user->level = 1;
        $user->streak_days = 1;
        $user->last_active_date = now()->toDateString();
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', app()->getLocale() === 'en'
            ? 'Welcome to SkillUp! You earned +50 starter XP.'
            : 'Selamat datang di SkillUp! Anda mendapatkan +50 XP awal.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();
        if ($user->isAdmin()) {
            return back()->withErrors([
                'email' => app()->getLocale() === 'en'
                    ? 'Admin passwords cannot be reset via public form.'
                    : 'Kata sandi admin tidak dapat direset melalui formulir publik.',
            ]);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('login')->with('success', app()->getLocale() === 'en'
            ? 'Password updated! Please log in with your new password.'
            : 'Kata sandi berhasil diperbarui! Silakan masuk.');
    }

    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (!Auth::user()->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => __('app.admin_access_required'),
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => app()->getLocale() === 'en'
                ? 'Invalid administrator credentials.'
                : 'Kredensial administrator tidak valid.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
