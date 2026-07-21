<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Debug: Check if admin exists
        $admin = Admin::where('email', $request->email)->first();
        Log::info('Admin login attempt', [
            'email' => $request->email,
            'admin_exists' => $admin ? 'yes' : 'no',
        ]);

        if ($admin) {
            // Debug: Check password
            $passwordValid = Hash::check($request->password, $admin->password);
            Log::info('Password check', ['is_valid' => $passwordValid ? 'yes' : 'no']);
        }

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            Log::info('Admin login successful', ['email' => $request->email]);
            $request->session()->regenerate();
            
            // Add a success message
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang di Dashboard Admin!');
        }

        Log::warning('Admin login failed', ['email' => $request->email]);

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.selection');
    }
}
