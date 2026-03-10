<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\AppNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class AuthController extends Controller
{
    /**
     * Show the Registration Form.
     */
    public function showRegister()
    {
        return view('register');
    }

    /**
     * Handle the Registration Data and notify Admins.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Ensure default role is set
        ]);

        // --- NOTIFY ADMINS ABOUT NEW USER ---
        $admins = User::where('role', 'admin')->get();
        
        if ($admins->count() > 0) {
            Notification::send($admins, new AppNotification([
                'title'   => 'New User Registered',
                'message' => $user->name . ' (' . $user->email . ') has joined the platform.',
                'url'     => url('/admin/users'), // Update this to your actual admin route
                'type'    => 'info'
            ]));
        }

        Auth::login($user);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    /**
     * Show the Login Form.
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Handle Login Attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}