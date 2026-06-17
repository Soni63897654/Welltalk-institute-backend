<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('Admin.Auth.login');
    }

    public function loginData(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();

            // role check
            if (Auth::user()->role_id == 1) {

                return response()->json([
                    'status' => true,
                    'message' => 'Login successful',
                    'redirect' => route('dashboard')
                ]);
            }

            Auth::logout();
            return response()->json([
                'status' => false,
                'message' => 'Access denied'
            ], 403);
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}