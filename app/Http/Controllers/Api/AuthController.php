<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user.
     *
     * @group Authentication
     * @bodyParam name string required Full name of the user. Example: John Doe
     * @bodyParam email string required Email address. Example: john@example.com
     * @bodyParam password string required Password (min 8 chars). Example: password123
     * @bodyParam password_confirmation string required Password confirmation. Example: password123
     *
     * @response 201 {
     *   "message": "Registrasi berhasil.",
     *   "data": {
     *     "user": { "id": 1, "name": "John Doe", "email": "john@example.com" },
     *     "token": "1|abc123..."
     *   }
     * }
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'data'    => [
                'user'  => $user->only(['id', 'name', 'email']),
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Login and get token.
     *
     * @group Authentication
     * @bodyParam email string required Email address. Example: admin@toko.com
     * @bodyParam password string required Password. Example: password
     *
     * @response 200 {
     *   "message": "Login berhasil.",
     *   "data": {
     *     "user": { "id": 1, "name": "Admin", "email": "admin@toko.com" },
     *     "token": "1|abc123..."
     *   }
     * }
     * @response 422 {
     *   "message": "Email atau password salah."
     * }
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Revoke previous tokens (optional)
        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'data'    => [
                'user'  => $user->only(['id', 'name', 'email']),
                'token' => $token,
            ],
        ]);
    }

    /**
     * Logout (revoke token).
     *
     * @group Authentication
     * @authenticated
     *
     * @response 200 {
     *   "message": "Logout berhasil."
     * }
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    /**
     * Get authenticated user profile.
     *
     * @group Authentication
     * @authenticated
     *
     * @response 200 {
     *   "data": { "id": 1, "name": "Admin", "email": "admin@toko.com" }
     * }
     */
    public function me(Request $request)
    {
        return response()->json(['data' => $request->user()->only(['id', 'name', 'email'])]);
    }
}
