<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset OTP verification view.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if (!session('reset_user_id')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Please enter your email to request an OTP.']);
        }
        return view('auth.reset-password');
    }

    /**
     * Handle verification and password reset.
     */
    public function store(Request $request): RedirectResponse
    {
        $userId = session('reset_user_id');
        if (!$userId) {
            return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Please request a new OTP.']);
        }

        $request->validate([
            'otp'      => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', 'min:8', 'max:16'],
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must be at most 16 characters.',
            'password.confirmed' => 'Passwords do not match.'
        ]);

        $user = User::findOrFail($userId);

        // Find active un-expired matching OTP
        $record = Otp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->where('used', false)
            ->latest()
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid OTP code. Please try again.']);
        }

        if ($record->isExpired()) {
            return back()->withErrors(['otp' => 'This OTP has expired. Please request a new code.']);
        }

        // Mark OTP as used
        $record->update(['used' => true]);

        // Reset password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Clean up session keys
        session()->forget(['reset_user_id', 'reset_email']);

        return redirect()->route('login')->with('success', 'Your password has been reset successfully! Please sign in with your new password.');
    }
}
