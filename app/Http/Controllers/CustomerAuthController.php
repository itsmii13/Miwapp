<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller as BaseController;

class CustomerAuthController extends BaseController
{
    public function showLogin()
    {
        return view('login-customer');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withInput()->with('customer_error', 'Email atau password salah.');
        }

        Auth::login($user);

        // Redirect ke halaman utama setelah login
        return redirect()->to('/');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to('/login-customer')->with('success', 'Logout berhasil.');
    }
}

