<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form (Laravel default).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information (Laravel default).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account (Laravel default).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // ══════════════════════════════════════════
    // USER PROFILE
    // ══════════════════════════════════════════

    public function showUser()
    {
        return view('user.profile');
    }

    public function updateUser(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:20',
            'city'     => 'nullable|string|max:100',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = ['name' => $request->name];
        if ($request->filled('phone'))    $data['phone'] = $request->phone;
        if ($request->filled('city'))     $data['city']  = $request->city;
        if ($request->filled('password')) $data['password'] = Hash::make($request->password);

        $user->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function uploadUserAvatar(Request $request): RedirectResponse
    {
        $request->validate(['avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);

        $user = auth()->user();

        // Delete old avatar
        if ($user->avatar && file_exists(public_path('avatars/' . $user->avatar))) {
            unlink(public_path('avatars/' . $user->avatar));
        }

        $filename = 'user_' . $user->id . '_' . time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('avatars'), $filename);
        $user->update(['avatar' => $filename]);

        return back()->with('success', 'Profile photo updated!');
    }

    // ══════════════════════════════════════════
    // VENDOR PROFILE
    // ══════════════════════════════════════════

    public function showVendor()
    {
        return view('vendor.profile');
    }

    public function updateVendor(Request $request): RedirectResponse
    {
        $user   = auth()->user();
        $vendor = $user->vendor;

        $request->validate([
            'name'           => 'required|string|max:255',
            'business_name'  => 'required|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'vehicle_number' => 'nullable|string|max:20',
            'description'    => 'nullable|string|max:1000',
            'password'       => 'nullable|min:8|confirmed',
        ]);

        // Update user
        $userData = ['name' => $request->name];
        if ($request->filled('password')) $userData['password'] = Hash::make($request->password);
        $user->update($userData);

        // Update vendor
        if ($vendor) {
            $vendor->update([
                'business_name'  => $request->business_name,
                'phone'          => $request->phone,
                'vehicle_number' => $request->vehicle_number,
                'description'    => $request->description,
            ]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    public function uploadVendorAvatar(Request $request): RedirectResponse
    {
        $request->validate(['avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);

        $user = auth()->user();

        if ($user->avatar && file_exists(public_path('avatars/' . $user->avatar))) {
            unlink(public_path('avatars/' . $user->avatar));
        }

        $filename = 'vendor_' . $user->id . '_' . time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('avatars'), $filename);
        $user->update(['avatar' => $filename]);

        return back()->with('success', 'Profile photo updated!');
    }
}
