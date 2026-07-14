<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;

class MarketplaceController extends Controller
{
    // User home - show all vendors
    public function index()
    {
        $vendors = Vendor::with(['user', 'category', 'location'])
            ->where('status', 'approved')
            ->where('is_online', true)
            ->get();

        $categories = Category::all();

        return view('user.home', compact('vendors', 'categories'));
    }

    // Show vendor profile + products
    public function vendorProfile($id)
    {
        $vendor = Vendor::with(['user', 'category', 'location'])
            ->where('status', 'approved')
            ->findOrFail($id);

        if (optional($vendor->category)->slug === 'garbage') {
            return redirect()->route('user.track.vendor', $id);
        }

        $products = $vendor->products()
            ->where('is_available', true)
            ->get();

        return view('user.vendor-profile', compact('vendor', 'products'));
    }
}
