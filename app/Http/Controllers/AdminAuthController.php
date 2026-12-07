<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Login admin khusus: email admin@tepuktangan.com dan password tepuktangan
        if ($credentials['email'] === 'admin@tepuktangan.com' && $credentials['password'] === 'tepuktangan') {
            Auth::login(User::firstOrCreate(
                ['email' => 'admin@tepuktangan.com'],
                ['name' => 'Administrator', 'password' => 'tepuktangan'],
            ));
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        // Login user biasa
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
