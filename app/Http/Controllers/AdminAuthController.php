<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminBasicAuth;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $user = (string) config('app.admin.user');
        $password = (string) config('app.admin.password');

        if ($user === '' || $password === '') {
            abort(503, 'Admin access is not configured. Set ADMIN_USER and ADMIN_PASSWORD in .env.');
        }

        $expected = AdminBasicAuth::sessionToken($user, $password);
        if (
            $request->hasSession()
            && $request->session()->get('admin_authenticated') === true
            && hash_equals($expected, (string) $request->session()->get('admin_token', ''))
        ) {
            return redirect()->route('admin.dashboard');
        }

        return view('pages.admin.login');
    }

    public function login(Request $request)
    {
        $user = (string) config('app.admin.user');
        $password = (string) config('app.admin.password');

        if ($user === '' || $password === '') {
            abort(503, 'Admin access is not configured. Set ADMIN_USER and ADMIN_PASSWORD in .env.');
        }

        $validated = $request->validate([
            'username' => 'required|string|max:120',
            'password' => 'required|string|max:200',
        ]);

        $validUser = hash_equals($user, (string) $validated['username']);
        $validPassword = hash_equals($password, (string) $validated['password']);

        if (!$validUser || !$validPassword) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => __('Invalid administrator username or password.')]);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'admin_authenticated' => true,
            'admin_user' => $user,
            'admin_token' => AdminBasicAuth::sessionToken($user, $password),
            'admin_logged_in_at' => now()->toIso8601String(),
        ]);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', __('Welcome back to the Admin & CMS Console.'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_authenticated',
            'admin_user',
            'admin_token',
            'admin_logged_in_at',
        ]);
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', __('Signed out of the Admin Console.'));
    }
}
