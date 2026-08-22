<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'role' => 'customer',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Welcome to HamroMenu! Your account has been created.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    protected function redirectByRole($user)
    {
        if ($user->role === 'restaurant_owner') {
            $restaurant = $user->ownedRestaurants()->first();
            if ($restaurant && in_array($restaurant->status, ['pending', 'rejected', 'suspended'])) {
                return redirect('/dashboard/owner/verification-pending');
            }
            return redirect('/dashboard/owner');
        }

        return match ($user->role) {
            'super_admin' => redirect('/dashboard/admin'),
            'manager' => redirect('/dashboard/manager'),
            'staff' => redirect('/dashboard/staff'),
            default => redirect()->route('home'),
        };
    }
}
