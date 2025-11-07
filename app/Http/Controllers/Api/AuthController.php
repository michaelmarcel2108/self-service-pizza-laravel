<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string',
        'email' => 'required|string|email|unique:users',
        'password' => 'required|string|min:6',
        ]);
        $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        ]);
        return response()->json([
        'message' => 'Register success',
        'user' => $user,
        ]);
    }
    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
            if (!$user || !Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'email'=>['Invalid credentials.'],
                ]);
        }
        
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
        'message' => 'Login success',
        'token' => $token,
        'token_type' => 'Bearer',
        ]);
    }

    // PROFILE
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
    // LOGOUT
    public function logout(Request $request)
    {
        if (!$request->user()) {
        // Jika tidak ada user (token hilang/invalid)
        return response()->json(['message' => 'Logout failed: Not authenticated.'], 401);
        }
        $request->user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();
        
        return response()->json(['message' => 'Logout success']);
    }
}
