<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Get cart from session
    private function getCart()
    {
        return session()->get('cart', []);
    }

    // Get cart json
    public function getCartJson()
    {
        $cart  = $this->getCart();
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
        return response()->json([
            'success' => true,
            'cart'    => array_values($cart),
            'total'   => $total,
            'count'   => count($cart)
        ]);
    }

    // Add to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::with('vendor.category')->findOrFail($request->product_id);
        $cart    = $this->getCart();

        if (optional($product->vendor->category)->slug === 'garbage') {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot place orders for garbage collection vendors.'
                ], 400);
            }
            return back()->with('error', 'You cannot place orders for garbage collection vendors.');
        }

        // Check if cart has products from different vendor
        if (!empty($cart)) {
            $firstItem    = reset($cart);
            $firstProduct = Product::find($firstItem['product_id']);

            if ($firstProduct->vendor_id !== $product->vendor_id) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You can only order from one vendor at a time. Clear your cart first.'
                    ], 400);
                }
                return back()->with('error', 'You can only order from one vendor at a time. Clear your cart first.');
            }
        }

        // Add or update cart
        $key = 'product_' . $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'name'         => $product->name,
                'price'        => $product->price,
                'unit'         => $product->unit,
                'quantity'     => $request->quantity,
                'vendor_id'    => $product->vendor_id,
                'vendor_name'  => $product->vendor->business_name,
            ];
        }

        session()->put('cart', $cart);

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $product->name . ' added to cart!',
                'cart'    => array_values($cart),
                'total'   => $total,
                'count'   => count($cart)
            ]);
        }

        return back()->with('success', $product->name . ' added to cart!');
    }

    // Remove from cart
    public function remove(Request $request)
    {
        $key  = 'product_' . $request->product_id;
        $cart = $this->getCart();

        unset($cart[$key]);
        session()->put('cart', $cart);

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart'    => array_values($cart),
                'total'   => $total,
                'count'   => count($cart)
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    // Update cart item quantity
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = $this->getCart();
        $key  = 'product_' . $request->product_id;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated.',
                'cart'    => array_values($cart),
                'total'   => $total,
                'count'   => count($cart)
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    // Clear cart
    public function clear(Request $request)
    {
        session()->forget('cart');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart cleared.',
                'cart'    => [],
                'total'   => 0,
                'count'   => 0
            ]);
        }

        return back()->with('success', 'Cart cleared.');
    }

    // Show cart
    public function index()
    {
        $cart  = $this->getCart();
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        return view('user.cart', compact('cart', 'total'));
    }
}
