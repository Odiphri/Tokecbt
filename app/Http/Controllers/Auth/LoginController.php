<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Attempt to login the user
        if (Auth::attempt($validated, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Get the authenticated user's role
            $user = Auth::user();
            $roleSlug = $user->role ? $user->role->slug : null;

            // Redirect based on role
            return match ($roleSlug) {
                'admin' => redirect()->route('admin.dashboard'),
                'hod' => redirect()->route('hod.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                'cbt' => redirect()->route('cbt.dashboard'),
                'student' => redirect()->route('student.dashboard'),
                'prefect' => redirect()->route('prefect.dashboard'),
                default => redirect()->route('home'),
            };
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
