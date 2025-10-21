<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Role selection
    public function showRoleSelection()
    {
        return view('auth.select-role');
    }

    // Show login form
    public function showLoginForm($role)
    {
        return view('auth.login', compact('role'));
    }

    // Handle login
    public function login(Request $request, $role)
    {
        $credentials = $request->only('username', 'password');
        $credentials['role'] = $role; // Make sure the role matches the login form

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 🔹 Redirect based on role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'staff') {
                return redirect()->route('staff.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['username' => 'Invalid credentials or role mismatch.']);
    }

    // Show register form
    public function showRegisterForm($role)
    {
        return view('auth.register', compact('role'));
    }

    // Handle registration
    public function register(Request $request, $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);

        Auth::login($user);

        // 🔹 Redirect new users based on their role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    // Logout
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('select.role')->with('status', 'You have been logged out successfully.');
}


}
