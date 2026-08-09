<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'contact' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return back()->with('success', 'Product successfully added!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'contact' => 'nullable|string|max:255',
        ]);

        $product->update($request->all());

        return back()->with('success', 'Product updated!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

public function stockIn(Request $request, Product $product)
    {
        $request->validate(['amount' => 'required|integer|min:1']);
        $product->increment('quantity', $request->amount);

        \App\Models\StockMovement::create([
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => $request->amount,
        ]);

        return back()->with('success', 'Stock added.');
    }

    public function stockOut(Request $request, Product $product)
    {
        $request->validate(['amount' => 'required|integer|min:1|max:' . $product->quantity]);
        $product->decrement('quantity', $request->amount);

        \App\Models\StockMovement::create([
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => $request->amount,
        ]);

        return back()->with('success', 'Stock removed.');
    }
}