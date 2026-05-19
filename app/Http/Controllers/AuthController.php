<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Form tampilan
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $sessionCart = session()->get('cart', []);

        $request->session()->regenerate();

        $user = Auth::user();
        $dbCart = $user->cart ?? [];
        $mergedCart = $dbCart;
        foreach ($sessionCart as $productId => $qty) {
            $mergedCart[$productId] = ($mergedCart[$productId] ?? 0) + $qty;
        }
        session()->put('cart', $mergedCart);
        $user->update(['cart' => $mergedCart]);

        $role = $user->role;
        if ($role === 'owner') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'driver') {
            return redirect()->route('driver.dashboard');
        }

        return redirect()->intended(route('home'));
    }

    // Proses register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s]+$/'],
            'email'                 => ['required', 'email:rfc,dns', 'unique:users,email', 'max:255'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.regex'       => 'Nama hanya boleh berisi huruf dan spasi.',
            'email.unique'     => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.min'     => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'   => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => strip_tags($validated['name']),
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'buyer',
        ]);

        Auth::login($user);

        $sessionCart = session()->get('cart', []);

        $request->session()->regenerate();

        if (!empty($sessionCart)) {
            session()->put('cart', $sessionCart);
            $user->update(['cart' => $sessionCart]);
        }

        return redirect()->route('home');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
