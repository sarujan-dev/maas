<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Place order
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.home')
                ->with('error', 'Your cart is empty.');
        }

$request->validate([
    'delivery_address' => 'required|string|max:500',
    'contact_number'   => 'required|string|max:10',
]);

        // Get vendor from cart
        $firstItem = reset($cart);
        $vendor    = Vendor::with('category')->findOrFail($firstItem['vendor_id']);

        if (optional($vendor->category)->slug === 'garbage') {
            return redirect()->route('user.home')
                ->with('error', 'Orders cannot be placed for garbage collection vendors.');
        }

        // Calculate total
        $total = array_sum(
            array_map(fn($i) => $i['price'] * $i['quantity'], $cart)
        );

        // Create order
$order = Order::create([
    'order_number'     => 'MV-' . strtoupper(Str::random(6)),
    'user_id'          => auth()->id(),
    'vendor_id'        => $vendor->id,
    'total_amount'     => $total,
    'status'           => 'pending',
    'delivery_address' => $request->delivery_address,
    'delivery_lat'     => $request->delivery_lat,
    'delivery_lng'     => $request->delivery_lng,
    'contact_number'   => $request->contact_number,  // ← add this
    'notes'            => $request->notes,
]);

        // Create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['price'] * $item['quantity'],
            ]);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('user.orders.track', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    // My orders list
    public function index()
    {
        $orders = Order::with(['vendor', 'items'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.orders', compact('orders'));
    }

    // Track order
    public function track($id)
    {
        $order = Order::with([
            'vendor.location',
            'vendor.category',
            'items.product'
        ])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

        return view('user.track', compact('order'));
    }
}
