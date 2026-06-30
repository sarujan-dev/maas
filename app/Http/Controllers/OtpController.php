<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function show()
    {
        if (!session('otp_user_id')) {
            return redirect()->route('register');
        }
        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('otp_user_id');
        $user   = User::findOrFail($userId);

        $record = Otp::where('user_id', $userId)
            ->where('otp', $request->otp)
            ->where('used', false)
            ->latest()
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        if ($record->isExpired()) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        $record->update(['used' => true]);
        $user->update(['email_verified_at' => now()]);

        session()->forget('otp_user_id');
        Auth::login($user);

// Role-based redirect
if ($user->role === 'vendor') {
    // Vendor profile was already created during registration — go straight to pending page
    return redirect()->route('vendor.pending');
}

return match($user->role) {
    'admin' => redirect()->route('admin.dashboard'),
    default => redirect()->route('user.home'),
};
    }

    public function resend()
    {
        $userId = session('otp_user_id');
        if (!$userId) return redirect()->route('register');

        $user = User::findOrFail($userId);

        Otp::where('user_id', $userId)->update(['used' => true]);

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Otp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new OtpMail($otp, $user->name));

        return back()->with('success', 'New OTP sent to your email.');
    }
}
