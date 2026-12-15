<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    private const ALLOWED_ROLES = [
        'client' => 'Client',
        'manager' => 'Manager',
        'admin' => 'Admin',
    ];

    public function register(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return response()->json(['error' => 'Fields name, email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        if (User::where('email', $data['email'])->exists()) {
            return response()->json(['error' => 'User with this email already exists'], Response::HTTP_CONFLICT);
        }

        $roleKey = strtolower((string) ($data['role'] ?? 'client'));
        if (!isset(self::ALLOWED_ROLES[$roleKey])) {
            return response()->json(['error' => 'Allowed roles: Client, Manager, Admin'], Response::HTTP_BAD_REQUEST);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => self::ALLOWED_ROLES[$roleKey],
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'token' => $token,
        ], Response::HTTP_CREATED);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->only(['email', 'password']);

        if (empty($credentials['email']) || empty($credentials['password'])) {
            return response()->json(['error' => 'Fields email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        $token = auth('api')->attempt($credentials);

        if (!$token) {
            return response()->json(['error' => 'Invalid email or password'], Response::HTTP_UNAUTHORIZED);
        }

        $user = auth('api')->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'token' => $token,
        ], Response::HTTP_OK);
    }

    public function me(): JsonResponse
    {
        $user = auth('api')->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ], Response::HTTP_OK);
    }

    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json(['message' => 'Logged out'], Response::HTTP_OK);
    }
}
