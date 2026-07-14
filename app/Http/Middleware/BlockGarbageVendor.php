<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockGarbageVendor
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = auth()->user();
        if ($user && $user->vendor && optional($user->vendor->category)->slug === 'garbage') {
            return redirect()->route('vendor.dashboard')
                ->with('error', 'This page is not accessible for garbage collection vendors.');
        }

        return $next($request);
    }
}
