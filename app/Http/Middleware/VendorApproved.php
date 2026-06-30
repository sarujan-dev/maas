<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VendorApproved
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user   = auth()->user();
        $vendor = $user->vendor;

        if (!$vendor) {
            return redirect()->route('vendor.profile.create');
        }

        if ($vendor->status === 'pending') {
            return redirect()->route('vendor.pending');
        }

        if ($vendor->status === 'rejected') {
            return redirect()->route('vendor.pending');
        }

        return $next($request);
    }
}
