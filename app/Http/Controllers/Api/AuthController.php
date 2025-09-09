<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login and create API token
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if email is verified for medical compliance
        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email address must be verified before accessing medical data.',
                'email_verified' => false
            ], 403);
        }

        // Create token with abilities based on user roles
        $abilities = $this->getUserAbilities($user);
        $token = $user->createToken($request->device_name, $abilities);

        return response()->json([
            'user' => $user->load('roles.permissions'),
            'token' => $token->plainTextToken,
            'abilities' => $abilities,
            'expires_at' => $token->accessToken->expires_at,
        ]);
    }

    /**
     * Logout and revoke token
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Logout from all devices
     */
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();
        
        return response()->json(['message' => 'Successfully logged out from all devices']);
    }

    /**
     * Get current user info
     */
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('roles.permissions'),
            'abilities' => $request->user()->currentAccessToken()->abilities ?? [],
        ]);
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request)
    {
        $request->validate([
            'device_name' => 'required'
        ]);

        $user = $request->user();
        
        // Delete current token
        $request->user()->currentAccessToken()->delete();
        
        // Create new token
        $abilities = $this->getUserAbilities($user);
        $token = $user->createToken($request->device_name, $abilities);

        return response()->json([
            'token' => $token->plainTextToken,
            'abilities' => $abilities,
            'expires_at' => $token->accessToken->expires_at,
        ]);
    }

    /**
     * Get user abilities based on roles and permissions
     */
    private function getUserAbilities(User $user): array
    {
        // Get all permissions from user's roles
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();
        
        // Add role-based abilities
        $roles = $user->getRoleNames()->toArray();
        
        // If user is admin, give full access
        if ($user->hasRole('admin')) {
            return ['*']; // Wildcard for full access
        }
        
        return array_merge($permissions, $roles);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'required_with:password',
            'password' => 'sometimes|required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify current password if changing password
        if ($request->has('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['errors' => ['current_password' => ['Current password is incorrect']]], 422);
            }
            $user->password = Hash::make($request->password);
        }

        // Update other fields
        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('email') && $request->email !== $user->email) {
            $user->email = $request->email;
            $user->email_verified_at = null; // Reset verification status
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh()->load('roles.permissions')
        ]);
    }

    /**
     * Enable/Disable Two Factor Authentication
     */
    public function toggleTwoFactor(Request $request)
    {
        $user = $request->user();
        
        if ($user->two_factor_secret) {
            // Disable 2FA
            $user->forceFill([
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ])->save();

            return response()->json(['message' => 'Two factor authentication disabled']);
        } else {
            // Enable 2FA - this would normally redirect to 2FA setup
            return response()->json([
                'message' => 'Two factor authentication setup required',
                'setup_url' => route('two-factor.qr-code') // This route is provided by Fortify
            ]);
        }
    }
}