<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\VendorNearbyMail;
use App\Models\Location;
use App\Models\Order;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LocationController extends Controller
{
    // Vendor updates their own location
    public function update(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $vendor = auth()->user()->vendor;

        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        // Update location
        Location::updateOrCreate(
            ['vendor_id' => $vendor->id],
            [
                'lat'        => $request->lat,
                'lng'        => $request->lng,
                'updated_at' => now(),
            ]
        );

        // Mark vendor online
        $vendor->update(['is_online' => true]);

        // Check if vendor is nearby any active order's customer
        $this->checkNearbyOrders($vendor, $request->lat, $request->lng);

        return response()->json([
            'success' => true,
            'lat'     => $request->lat,
            'lng'     => $request->lng,
        ]);
    }

    // Check if vendor is near customer and notify
    private function checkNearbyOrders(Vendor $vendor, float $vendorLat, float $vendorLng): void
    {
        // Get active on_the_way orders for this vendor that haven't been notified yet
        $activeOrders = Order::with(['user'])
            ->where('vendor_id', $vendor->id)
            ->where('status', 'on_the_way')
            ->where('nearby_notified', false)
            ->whereNotNull('delivery_lat')
            ->whereNotNull('delivery_lng')
            ->get();

        foreach ($activeOrders as $order) {
            $distance = $this->calcDistance(
                $vendorLat,
                $vendorLng,
                (float) $order->delivery_lat,
                (float) $order->delivery_lng
            );

            // Within 500 meters
            if ($distance <= 0.5) {
                // Mark as notified first to prevent duplicate emails
                $order->update(['nearby_notified' => true]);

                // Send email to customer
                try {
                    Mail::to($order->user->email)->send(new VendorNearbyMail($order));
                    Log::info("Nearby notification sent for order #{$order->order_number}");
                } catch (\Exception $e) {
                    Log::error("Nearby notification failed: " . $e->getMessage());
                }
            }
        }
    }

    // Calculate distance in km using Haversine formula
    private function calcDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat/2) * sin($dLat/2) +
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
                sin($dLng/2) * sin($dLng/2);
        return $R * 2 * atan2(sqrt($a), sqrt(1-$a));
    }

    // Get single vendor location
    public function vendorLocation($vendorId)
    {
        $location = Location::where('vendor_id', $vendorId)->first();

        if (!$location) {
            return response()->json(['error' => 'Location not found'], 404);
        }

        return response()->json([
            'lat'        => (float) $location->lat,
            'lng'        => (float) $location->lng,
            'updated_at' => $location->updated_at,
        ]);
    }

    // Get all online vendors
    public function allVendors()
    {
        $vendors = Vendor::with(['category', 'location'])
            ->where('status', 'approved')
            ->where('is_online', true)
            ->whereHas('location')
            ->get()
            ->map(fn($v) => [
                'id'            => $v->id,
                'name'          => $v->business_name,
                'category'      => $v->category->name,
                'category_slug' => $v->category->slug,
                'emoji'         => $v->category->emoji,
                'color'         => $v->category->color,
                'lat'           => (float) $v->location->lat,
                'lng'           => (float) $v->location->lng,
            ]);

        return response()->json($vendors);
    }

    // Save user location for order
    public function saveUserLocation(Request $request)
    {
        $request->validate([
            'lat'      => 'required|numeric',
            'lng'      => 'required|numeric',
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::where('user_id', auth()->id())
            ->findOrFail($request->order_id);

        $order->update([
            'delivery_lat' => $request->lat,
            'delivery_lng' => $request->lng,
        ]);

        return response()->json(['success' => true]);
    }

    // Vendor goes offline
    public function goOffline()
    {
        $vendor = auth()->user()->vendor;

        if ($vendor) {
            $vendor->update(['is_online' => false]);
        }

        return response()->json(['success' => true]);
    }
}
