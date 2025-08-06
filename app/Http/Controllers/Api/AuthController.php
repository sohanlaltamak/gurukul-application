<?php
// app/Http/Controllers/Api/AuthController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserLogginData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
            'device_token' => 'nullable|string',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = User::where('username', $request->username)
                   ->orWhere('email', $request->username)
                   ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Update device token
        if ($request->device_token) {
            $user->update(['and_token' => $request->device_token]);
        }

        // Log user login
        UserLogginData::create([
            'user_id' => $user->id,
            'status' => 'login',
            'time_stamp' => now()->format('H:i:s'),
            'user_lat' => $request->lat ?? '',
            'user_lng' => $request->lng ?? '',
            'added_date' => now(),
        ]);

        // Generate API token
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'merchant_email' => $user->merchant_email,
                    'user_version' => $user->user_version,
                    'curr_version' => $user->curr_version,
                ],
                'token' => $token
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // Log user logout
        UserLogginData::create([
            'user_id' => $user->id,
            'status' => 'logout',
            'time_stamp' => now()->format('H:i:s'),
            'user_lat' => $request->lat ?? '',
            'user_lng' => $request->lng ?? '',
            'added_date' => now(),
        ]);

        // Revoke token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }

    public function profile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'status' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'merchant_email' => $user->merchant_email,
                    'user_version' => $user->user_version,
                    'curr_version' => $user->curr_version,
                ]
            ]
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user->update($request->only(['name', 'email', 'phone']));

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'data' => ['user' => $user]
        ]);
    }
}
