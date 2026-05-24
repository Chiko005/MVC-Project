<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function handleLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Logged in as Admin successfully!');
            } elseif ($user->isSeller()) {
                if ($user->is_approved) {
                    return redirect()->route('seller.dashboard')->with('success', 'Welcome back to your Seller Dashboard!');
                } else {
                    return redirect()->route('seller.pending');
                }
            } else {
                return redirect()->route('home')->with('success', 'Welcome back, ' . $user->name . '!');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function registerCustomer()
    {
        return view('auth.register', ['role' => 'customer']);
    }

    public function handleRegisterCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'is_approved' => true,
            'phone' => $data['phone'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Welcome to the Marketplace! Account registered.');
    }

    public function registerSeller()
    {
        return view('auth.register', ['role' => 'seller']);
    }

    public function handleRegisterSeller(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'shop_name' => 'required|string|max:255|unique:users,shop_name',
            'shop_description' => 'required|string|min:10',
            'phone' => 'required|string',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'seller',
            'is_approved' => false, // Requires admin approval!
            'shop_name' => $data['shop_name'],
            'shop_description' => $data['shop_description'],
            'phone' => $data['phone'],
        ]);

        Auth::login($user);

        return redirect()->route('seller.pending');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
