<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->merge([
            'tehsil' => $request->input('tehsil', $request->input('location_tehsil')),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:120',
            'tehsil' => 'nullable|string|max:120',
            'cnic' => 'nullable|string|regex:/^\d{5}-\d{7}-\d{1}$/|unique:users,cnic',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'tehsil' => $request->tehsil,
            'cnic' => $request->cnic,
            'password' => Hash::make($request->password),
        ]);

        Role::findOrCreate('user', 'web');
        $user->assignRole('user');

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
            'message' => 'Registration successful',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
            'message' => 'Login successful',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user()->loadCount([
            'bookingsAsRenter',
            'listings',
        ]);

        return response()->json([
            'data' => array_merge($user->toArray(), [
                'role' => $user->getRoleNames()->first() ?? 'user',
                'cnic_verified' => ! is_null($user->verified_at),
                'total_bookings' => $user->bookings_as_renter_count,
                'total_listings' => $user->listings_count,
            ]),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'tehsil' => 'nullable|string|max:255',
            'cnic' => 'nullable|string|regex:/^\d{5}-\d{7}-\d{1}$/|unique:users,cnic,'.$user->id,
        ]);

        $user->update(array_filter($validated, static fn ($value) => $value !== null));

        return response()->json([
            'data' => $user->fresh(),
            'message' => 'Profile updated successfully',
        ]);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $path = $request->file('photo')->store('profile-photos', 'public');
            $user->update(['profile_photo_path' => $path]);
        }

        return response()->json([
            'photo_url' => $user->fresh()->profile_photo_url,
            'message' => 'Photo uploaded successfully',
        ]);
    }
}
