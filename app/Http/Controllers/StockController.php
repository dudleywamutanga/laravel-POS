<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        $movements = StockMovement::with('product')->latest()->take(20)->get();

        return view('stock.index', compact('products', 'movements'));
    }
}