<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $vendor   = auth()->user()->vendor;
        $products = Product::where('vendor_id', $vendor->id)->orderBy('name')->get();
        return view('vendor.products', compact('products'));
    }

    // Bulk store — handles array of products
    public function store(Request $request)
    {
        $vendor = auth()->user()->vendor;

        $request->validate([
            'products'                    => 'required|array|min:1',
            'products.*.name'             => 'required|string|max:255',
            'products.*.price'            => 'required|numeric|min:0',
            'products.*.unit'             => 'required|string',
            'products.*.stock_quantity'   => 'nullable|integer|min:0',
            'products.*.note'             => 'nullable|string|max:500',
        ]);

        $count = 0;
        foreach ($request->products as $p) {
            if (empty($p['name'])) continue;
            Product::create([
                'vendor_id'      => $vendor->id,
                'name'           => trim($p['name']),
                'price'          => $p['price'],
                'unit'           => $p['unit'],
                'stock_quantity' => $p['stock_quantity'] ?? 0,
                'note'           => $p['note'] ?? null,
                'is_available'   => true,
                'product_image'  => null,
            ]);
            $count++;
        }

        return redirect()->route('vendor.products.index')
            ->with('success', "✅ {$count} product(s) added successfully!");
    }

    public function update(Request $request, $id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)->findOrFail($id);

        $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'unit'           => 'required|string',
            'stock_quantity' => 'nullable|integer|min:0',
            'note'           => 'nullable|string|max:500',
        ]);

        $product->update([
            'name'           => $request->name,
            'price'          => $request->price,
            'unit'           => $request->unit,
            'stock_quantity' => $request->stock_quantity ?? 0,
            'note'           => $request->note,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', "✅ {$product->name} updated successfully!");
    }

    public function destroy($id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)->findOrFail($id);
        $name    = $product->name;
        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', "🗑️ {$name} deleted.");
    }

    // Toggle available/unavailable
    public function toggle($id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)->findOrFail($id);
        $product->update(['is_available' => !$product->is_available]);

        return back()->with('success', $product->name . ' is now ' . ($product->is_available ? 'available' : 'hidden') . '.');
    }

    // AJAX quantity update
    public function updateQuantity(Request $request, $id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)->findOrFail($id);

        $request->validate(['quantity' => 'required|integer|min:0']);

        $product->update(['stock_quantity' => $request->quantity]);

        // Auto hide if out of stock
        if ($request->quantity == 0) {
            $product->update(['is_available' => false]);
        }

        return response()->json(['success' => true, 'quantity' => $request->quantity]);
    }

    public function uploadImage(Request $request, $id)
{
    $vendor  = auth()->user()->vendor;
    $product = Product::where('vendor_id', $vendor->id)->findOrFail($id);

    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Delete old image
    if ($product->product_image && file_exists(public_path('products/' . $product->product_image))) {
        unlink(public_path('products/' . $product->product_image));
    }

    $filename = 'product_' . $id . '_' . time() . '.' . $request->image->extension();
    $request->image->move(public_path('products'), $filename);

    $product->update(['product_image' => $filename]);

    return response()->json(['success' => true, 'image' => asset('products/' . $filename)]);
}
}
