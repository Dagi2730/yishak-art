<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Admin registered successfully!',
            'admin' => $admin,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Enforce only the single allowed admin account (case-insensitive)
        if (strtolower($credentials['email']) !== 'yishak@gmail.com') {
            Log::warning('Admin login rejected: not allowed email', ['email' => $credentials['email']]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Always log out user session before admin login
        Auth::guard('web')->logout();
        // Try normal guard attempt first
        $attempted = Auth::guard('admin')->attempt($credentials);

        // If attempt failed, try a fallback using Hash::check against the admin record
        $admin = Admin::where('email', $credentials['email'])->first();
        if (! $attempted) {
            if ($admin && Hash::check($credentials['password'], $admin->password)) {
                Auth::guard('admin')->login($admin);
                $attempted = true;
            }
        }

        if (! $attempted) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $admin = Auth::guard('admin')->user();
        $token = $admin->createToken('auth_token')->plainTextToken;

        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        $isSuperAdmin = strtolower($admin->email) === 'yishak@gmail.com';

        return response()->json([
            'message' => 'Login successful!',
            'admin' => $admin,
            'token' => $token,
            'is_super_admin' => $isSuperAdmin,
            // Always send dashboard URL for successful admin logins
            'redirect_url' => url('/admin/dashboard'),
        ]);
    }

    public function logout(Request $request)
    {
        // Logout from session
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Delete API tokens
        if ($request->user()) {
            $request->user()->tokens()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully!',
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
}
