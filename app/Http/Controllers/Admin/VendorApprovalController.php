<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\VendorStatusMail;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VendorApprovalController extends Controller
{
    // Show all vendors
    public function index()
    {
        $vendors = Vendor::with(['user', 'category'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->paginate(10);

        $pendingCount  = Vendor::where('status', 'pending')->count();
        $approvedCount = Vendor::where('status', 'approved')->count();
        $rejectedCount = Vendor::where('status', 'rejected')->count();

        return view('admin.vendors.index', compact(
            'vendors',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    // Approve vendor
    public function approve($id)
    {
        $vendor = Vendor::with('user')->findOrFail($id);
        $vendor->update(['status' => 'approved']);

        Mail::to($vendor->user->email)
            ->send(new VendorStatusMail($vendor, 'approved'));

        return back()->with('success', $vendor->business_name . ' has been approved!');
    }

    // Reject vendor
    public function reject($id)
    {
        $vendor = Vendor::with('user')->findOrFail($id);
        $vendor->update(['status' => 'rejected']);

        Mail::to($vendor->user->email)
            ->send(new VendorStatusMail($vendor, 'rejected'));

        return back()->with('success', $vendor->business_name . ' has been rejected.');
    }
}
