<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->hasRole('admin')) {
                return redirect()->route('admin.homepage');
            }

            return redirect()->route('homepage');

        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function registerForm(): View
    {
        return view('home.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()->create($validated);

        $userRole = Role::query()->firstOrCreate([
            'name' => 'user',
        ]);

        $user->roles()->sync([$userRole->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('homepage');
    }

    public function profile(): View
    {
        $user = Auth::user()->load([
            'roles',
            'orders' => function ($query) {
                $query->with('items')->latest();
            },
            'messages' => function ($query) {
                $query->latest();
            },
        ]);

        return view('home.profile', [
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('homepage'); // If you want you send to login
        route('login');
    }
}
