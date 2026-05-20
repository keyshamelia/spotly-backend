<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role'     => 'required',
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8',
            'address'  => 'required',
            'contact'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Error',
                'message' => $validator->errors()
            ], 400);
        }

        try {
            $user = User::create([
                'role_id'  => $request->role,
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'address'  => $request->address,
                'contact'  => $request->contact,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'user aman, bos!',
                'token'   => $user->createToken('auth_token')->plainTextToken
            ], 201);

        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 'Error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'Error',
                'message' => $validator->errors()
            ], 400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'email atau password salah!'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        // ── Catat login log ──────────────────────────────────
        LoginLog::create([
            'user_id'      => $user->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'logged_in_at' => now(),
        ]);

        // ── Auto-delete log > 30 hari ────────────────────────
        LoginLog::where('logged_in_at', '<', now()->subDays(30))->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'login sukses, bos!',
            'data'    => [
                'user'  => $user,
                'token' => $token
            ]
        ], 200);
    }
}