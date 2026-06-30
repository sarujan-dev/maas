<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Mail\OtpMail;
use App\Models\Otp;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
public function store(Request $request): RedirectResponse
{
    $rules = [
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role'     => ['required', 'in:user,vendor'],
        'phone'    => ['nullable', 'string', 'max:20'],
    ];

    // Extra validation only if registering as vendor
    if ($request->role === 'vendor') {
        $rules['business_name']  = ['required', 'string', 'max:255'];
        $rules['category_id']    = ['required', 'exists:categories,id'];
        $rules['vehicle_number'] = ['required', 'string', 'max:50'];
    }

    $request->validate($rules);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $request->role,
        'phone'    => $request->phone,
    ]);

    // If vendor, create the vendor profile immediately
    if ($request->role === 'vendor') {
        \App\Models\Vendor::create([
            'user_id'        => $user->id,
            'category_id'    => $request->category_id,
            'business_name'  => $request->business_name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'status'         => 'pending', // still needs admin approval
        ]);
    }

    // Generate OTP
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    Otp::create([
        'user_id'    => $user->id,
        'otp'        => $otp,
        'expires_at' => now()->addMinutes(10),
    ]);

    Mail::to($user->email)->send(new OtpMail($otp, $user->name));

    session(['otp_user_id' => $user->id]);

    return redirect()->route('otp.verify');
}
}
