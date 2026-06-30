<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Order;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id'  => 'required|exists:orders,id',
            'rating'    => 'required|integer|min:1|max:5',
            'comment'   => 'nullable|string|max:500',
        ]);

        $order = Order::where('user_id', auth()->id())
            ->where('status', 'delivered')
            ->findOrFail($request->order_id);

        // Check already rated
        if ($order->rating) {
            return back()->with('error', 'You have already rated this order.');
        }

        Rating::create([
            'user_id'   => auth()->id(),
            'vendor_id' => $order->vendor_id,
            'order_id'  => $order->id,
            'rating'    => $request->rating,
            'comment'   => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your rating! ⭐');
    }
}
