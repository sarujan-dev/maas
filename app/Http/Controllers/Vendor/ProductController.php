<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $vendor   = auth()->user()->vendor;
        $products = Product::where('vendor_id', $vendor->id)
            ->latest()
            ->get();

        return view('vendor.products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('vendor.products.create');
    }

    // Store product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $vendor = auth()->user()->vendor;

        Product::create([
            'vendor_id'    => $vendor->id,
            'name'         => $request->name,
            'price'        => $request->price,
            'unit'         => $request->unit,
            'description'  => $request->description,
            'is_available' => true,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        return view('vendor.products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'unit'        => $request->unit,
            'description' => $request->description,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted!');
    }

    // Toggle availability
    public function toggle($id)
    {
        $vendor  = auth()->user()->vendor;
        $product = Product::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        $product->update([
            'is_available' => !$product->is_available
        ]);

        return back()->with('success', 'Product status updated!');
    }
}
