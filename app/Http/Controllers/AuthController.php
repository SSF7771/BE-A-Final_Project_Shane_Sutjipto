<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Show Register Form
    public function showRegister() {
        return view('auth.register');
    }

    // Handle Registration
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|min:3|max:40',
            'email' => 'required|string|email|ends_with:@gmail.com|unique:users',
            'password' => 'required|string|min:6|max:12',
            'phone' => 'required|string|starts_with:08',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'user', // Default to regular user
        ]);

        Auth::login($user);

        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    // Show Login Form
    public function showLogin() {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check role
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect('/admin');
            }

            else
                return redirect('/items');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('items.index');
    }
}
