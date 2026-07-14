<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Mail\OrderAcceptedOtpMail;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $vendor = auth()->user()->vendor;

        $orders = Order::with(['user', 'items.product'])
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->get();

        $pendingCount   = $orders->where('status', 'pending')->count();
        $acceptedCount  = $orders->where('status', 'accepted')->count();
        $deliveredCount = $orders->where('status', 'delivered')->count();

        return view('vendor.orders', compact('orders', 'pendingCount', 'acceptedCount', 'deliveredCount'));
    }

    // Accept order → reduce stock automatically
    public function accept($id)
    {
        $vendor = auth()->user()->vendor;
        $order  = Order::with(['user', 'items.product'])
            ->where('vendor_id', $vendor->id)
            ->findOrFail($id);

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $order->update([
            'status'                  => 'accepted',
            'delivery_otp'            => $otp,
            'delivery_otp_expires_at' => now()->addHours(6),
            'delivery_otp_sent_at'    => now(),
        ]);

        // ── Auto reduce stock for each item ──
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product && $product->stock_quantity !== null) {
                $newQty = max(0, $product->stock_quantity - $item->quantity);
                $product->update([
                    'stock_quantity' => $newQty,
                    'is_available'   => $newQty > 0, // hide if out of stock
                ]);
            }
        }

        Mail::to($order->user->email)->send(new OrderAcceptedOtpMail($order));

        return back()->with('success', 'Order #' . $order->order_number . ' accepted! Stock updated. Delivery code sent to customer.');
    }

    public function onTheWay($id)
    {
        $vendor = auth()->user()->vendor;
        $order  = Order::where('vendor_id', $vendor->id)->findOrFail($id);
        $order->update(['status' => 'on_the_way']);

        return back()->with('success', 'Order marked as On the Way!');
    }

    public function verifyDeliveryOtp(Request $request, $id)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $vendor = auth()->user()->vendor;
        $order  = Order::where('vendor_id', $vendor->id)
            ->where('status', 'on_the_way')
            ->findOrFail($id);

        if (!$order->delivery_otp) {
            return back()->withErrors(['otp' => 'No delivery code found for this order.']);
        }
        if ($order->isOtpExpired()) {
            return back()->withErrors(['otp' => 'This delivery code has expired. Contact the customer.']);
        }
        if ($request->otp !== $order->delivery_otp) {
            return back()->withErrors(['otp' => 'Incorrect code. Please check with the customer and try again.']);
        }

        $order->update([
            'status'                  => 'delivered',
            'delivery_otp'            => null,
            'delivery_otp_expires_at' => null,
        ]);

        return back()->with('success', '✅ Delivery confirmed! Order #' . $order->order_number . ' completed.');
    }

    public function reject($id)
    {
        $vendor = auth()->user()->vendor;
        $order  = Order::where('vendor_id', $vendor->id)->findOrFail($id);
        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order rejected.');
    }
}
