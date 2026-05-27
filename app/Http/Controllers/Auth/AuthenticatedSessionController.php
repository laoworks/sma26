<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show login page
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = $request->login;

        // Detect email or NIP
        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'nip';

        // Attempt login
        if (!Auth::attempt([
            $field => $login,
            'password' => $request->password,
        ], $request->boolean('remember'))) {

            return back()
                ->withErrors([
                    'login' => 'Email atau NIP / password salah.',
                ])
                ->onlyInput('login');
        }

        // Regenerate session
        $request->session()->regenerate();

        $user = Auth::user();

        /**
         * Redirect by role
         */
        return match ($user->role) {

            'admin' => redirect()->route('admin.dashboard'),

            'guru' => redirect()->route('guru.dashboard'),

            'kepala_sekolah' => redirect()->route('kepala-sekolah.dashboard'),

            'operator' => redirect()->route('operator.dashboard'),



            default => redirect()->route('login'),
        };
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
