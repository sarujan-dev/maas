<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorProfileController extends Controller
{
    // Show vendor registration form
    public function create()
    {
        $user = auth()->user();

        // If already registered redirect to dashboard
        if ($user->vendor) {
            return redirect()->route('vendor.dashboard');
        }

        $categories = Category::all();
        return view('vendor.profile.create', compact('categories'));
    }

    // Store vendor profile
    public function store(Request $request)
    {
        $request->validate([
            'business_name'  => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'phone'          => 'required|string|max:20',
            'vehicle_number' => 'required|string|max:50',
            'description'    => 'nullable|string|max:500',
        ]);

        Vendor::create([
            'user_id'        => auth()->id(),
            'category_id'    => $request->category_id,
            'business_name'  => $request->business_name,
            'phone'          => $request->phone,
            'vehicle_number' => $request->vehicle_number,
            'description'    => $request->description,
            'status'         => 'pending',
        ]);

        return redirect()->route('vendor.pending')
            ->with('success', 'Profile submitted! Wait for admin approval.');
    }

    // Pending approval page
    public function pending()
    {
        $vendor = auth()->user()->vendor;

        // If no vendor profile yet
        if (!$vendor) {
            return redirect()->route('vendor.profile.create');
        }

        // If already approved go to dashboard
        if ($vendor->status === 'approved') {
            return redirect()->route('vendor.dashboard');
        }

        return view('vendor.pending', compact('vendor'));
    }
}
