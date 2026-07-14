<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    /**
     * Show OTP verification page.
     */
    public function show()
    {
        // Must have pending registration or otp_user_id in session
        if (!session('pending_registration') && !session('otp_user_id')) {
            return redirect()->route('register');
        }
        return view('auth.otp');
    }

    /**
     * Verify OTP and create user if valid.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        // ── NEW FLOW: pending_registration in session ──
        if (session('pending_registration')) {
            return $this->verifyPendingRegistration($request);
        }

        // ── OLD FLOW: existing user OTP (email verification) ──
        if (session('otp_user_id')) {
            return $this->verifyExistingUser($request);
        }

        return redirect()->route('register')
            ->withErrors(['otp' => 'Session expired. Please register again.']);
    }

    /**
     * Verify OTP for pending registration (new flow).
     * Creates user in DB only after OTP is verified.
     */
    private function verifyPendingRegistration(Request $request)
    {
        $pending  = session('pending_registration');
        $otp      = session('pending_otp');
        $expiresAt= session('pending_otp_expires_at');

        // Check OTP match
        if ($request->otp !== $otp) {
            return back()->withErrors(['otp' => 'Incorrect verification code. Please try again.']);
        }

        // Check expiry
        if (now()->timestamp > $expiresAt) {
            session()->forget(['pending_registration', 'pending_otp', 'pending_otp_expires_at']);
            return redirect()->route('register')
                ->withErrors(['otp' => 'Verification code expired. Please register again.']);
        }

        // ── OTP verified! Now save user to DB ──
        $user = User::create([
            'name'              => $pending['name'],
            'email'             => $pending['email'],
            'password'          => $pending['password'], // already hashed
            'role'              => $pending['role'],
            'phone'             => $pending['phone'],
            'email_verified_at' => now(),
        ]);

        // If vendor → create vendor profile as pending
        if ($pending['role'] === 'vendor') {
            \App\Models\Vendor::create([
                'user_id'        => $user->id,
                'category_id'    => $pending['category_id'],
                'business_name'  => $pending['business_name'],
                'phone'          => $pending['phone'],
                'vehicle_number' => $pending['vehicle_number'],
                'status'         => 'pending', // needs admin approval
            ]);
        }

        // Clear session
        session()->forget([
            'pending_registration',
            'pending_otp',
            'pending_otp_expires_at',
        ]);

        // Log user in
        Auth::login($user);

        // Redirect based on role
        if ($user->role === 'vendor') {
            return redirect()->route('vendor.pending')
                ->with('success', '✅ Registration complete! Your vendor account is pending admin approval.');
        }

        return redirect()->route('user.home')
            ->with('success', '✅ Welcome to MaaS, ' . $user->name . '!');
    }

    /**
     * Verify OTP for existing user (old flow — kept for compatibility).
     */
    private function verifyExistingUser(Request $request)
    {
        $userId = session('otp_user_id');
        $user   = User::find($userId);

        if (!$user) {
            return redirect()->route('register')
                ->withErrors(['otp' => 'Session expired. Please register again.']);
        }

        $otpRecord = Otp::where('user_id', $userId)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        // Mark verified
        $user->update(['email_verified_at' => now()]);
        $otpRecord->delete();
        session()->forget('otp_user_id');

        Auth::login($user);

        if ($user->role === 'vendor') {
            return redirect()->route('vendor.pending');
        }

        return redirect()->route('user.home');
    }

    /**
     * Resend OTP.
     */
    public function resend(Request $request)
    {
        // New flow
        if (session('pending_registration')) {
            $pending = session('pending_registration');
            $otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            session([
                'pending_otp'            => $otp,
                'pending_otp_expires_at' => now()->addMinutes(10)->timestamp,
            ]);

            try {
                Mail::to($pending['email'])->send(new OtpMail($otp, $pending['name']));
            } catch (\Exception $e) {
                \Log::error('OTP resend error: ' . $e->getMessage());
            }

            return back()->with('success', 'A new verification code has been sent to ' . $pending['email']);
        }

        // Old flow
        if (session('otp_user_id')) {
            $user = User::find(session('otp_user_id'));
            if (!$user) return redirect()->route('register');

            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            Otp::updateOrCreate(
                ['user_id' => $user->id],
                ['otp' => $otp, 'expires_at' => now()->addMinutes(10)]
            );

            try {
                Mail::to($user->email)->send(new OtpMail($otp, $user->name));
            } catch (\Exception $e) {}

            return back()->with('success', 'A new verification code has been sent.');
        }

        return redirect()->route('register');
    }
}
