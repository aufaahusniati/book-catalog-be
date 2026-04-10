<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // token JWT
            $token = auth('api')->login($user);

            return response()->json([
                'message' => 'User successfully registered',
                'user' => $user,
                'authorization' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Internal server error'
            ], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }

            $credentials = $request->only('email', 'password');

            // email & password
            $token = auth('api')->attempt($credentials);
            if (!$token) {
                return response()->json([
                    'error' => 'Unauthorized. Email atau password salah.'
                ], 401);
            }

            return response()->json([
                'message' => 'Login successful',
                'user' => auth('api')->user(),
                'authorization' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Internal server error'
            ], 500);
        }
    }

    // Logout
    public function logout()
    {
        try {
            auth('api')->logout();

            return response()->json([
                'message' => 'Successfully logged out',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Internal server error'
            ], 500);
        }
    }
}
