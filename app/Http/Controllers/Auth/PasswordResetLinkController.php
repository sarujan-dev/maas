<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'This email address is not registered in our system.'
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        // Invalidate old OTPs for this user
        Otp::where('user_id', $user->id)->update(['used' => true]);

        // Generate 6 digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save OTP
        Otp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        // Send OTP Mail
        Mail::to($user->email)->send(new OtpMail($otp, $user->name));

        // Save progress in session
        session([
            'reset_user_id' => $user->id,
            'reset_email'   => $user->email
        ]);

        return redirect()->route('password.reset')->with('success', 'A verification OTP has been sent to your email.');
    }
}
