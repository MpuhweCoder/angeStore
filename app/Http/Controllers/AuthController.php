<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =========================================================
    // REGISTER
    // =========================================================

    // Show the registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration form POST
    public function register(Request $request)
    {
        // Validate all fields before touching the database
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:30', 'unique:users,username'],
            'email'    => ['required', 'email', 'unique:users,email'],
            // 'confirmed' checks that password === password_confirmation field
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // role must be exactly 'admin' or 'user'
            'role'     => ['required', 'in:admin,user'],
        ]);

        // Hash the password with bcrypt before saving
        // (If using Laravel 10+ 'hashed' cast, this is technically automatic,
        //  but explicit bcrypt() here is clearer and always safe)
        $validated['password'] = bcrypt($validated['password']);

        // Create the user record in the database
        $user = User::create($validated);

        // Log the user in immediately after registration
        Auth::login($user);

        // Redirect to the correct dashboard based on their role
        return $this->redirectByRole($user);
    }

    // =========================================================
    // LOGIN
    // =========================================================

    // Show the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login form POST
    public function login(Request $request)
    {
        // Validate basic input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt() looks up the user by email and verifies
        // the password against the bcrypt hash in the database.
        // Second argument handles the "remember me" checkbox.
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // Regenerate session ID to prevent session fixation attacks
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        // If credentials don't match, send back with an error
        // withErrors() places the message in the 'email' error bag
        // onlyInput('email') re-populates only the email field (not password)
        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    // =========================================================
    // LOGOUT
    // =========================================================

    public function logout(Request $request)
    {
        Auth::logout(); // Clear auth from session

        $request->session()->invalidate();      // Delete all session data
        $request->session()->regenerateToken(); // New CSRF token for security

        return redirect()->route('login')
            ->with('success', 'You have been logged out.');
    }

    // =========================================================
    // HELPER: redirect to correct dashboard by role
    // =========================================================

    private function redirectByRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome, ' . $user->username . '!');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Welcome, ' . $user->username . '!');
    }
}