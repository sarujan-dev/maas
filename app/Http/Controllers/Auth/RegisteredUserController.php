<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Mail\OtpMail;
use App\Models\Otp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $categories = \App\Models\Category::all();
        return view('auth.register', compact('categories'));
    }

    /**
     * Handle an incoming registration request.
     * Store data in SESSION only — NOT in DB yet.
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:user,vendor'],
            'phone'    => ['nullable', 'string', 'max:20'],
        ];

        if ($request->role === 'vendor') {
            $rules['business_name']  = ['required', 'string', 'max:255'];
            $rules['category_id']    = ['required', 'exists:categories,id'];
            $rules['vehicle_number'] = ['required', 'string', 'max:50'];
        }

        $request->validate($rules);

        // ── Store all registration data in SESSION (not DB yet) ──
        session([
            'pending_registration' => [
                'name'            => $request->name,
                'email'           => $request->email,
                'password'        => Hash::make($request->password),
                'role'            => $request->role,
                'phone'           => $request->phone,
                // vendor fields
                'business_name'   => $request->business_name,
                'category_id'     => $request->category_id,
                'vehicle_number'  => $request->vehicle_number,
            ]
        ]);

        // ── Generate and send OTP ──
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in session too (no user_id yet)
        session([
            'pending_otp'            => $otp,
            'pending_otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        // Send OTP email
        try {
            Mail::to($request->email)->send(new OtpMail($otp, $request->name));
        } catch (\Exception $e) {
            \Log::error('OTP mail error: ' . $e->getMessage());
        }

        return redirect()->route('otp.verify');
    }
}
