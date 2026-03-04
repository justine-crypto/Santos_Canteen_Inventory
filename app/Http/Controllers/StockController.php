<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;

class StockController extends Controller
{
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('deliveries.create', compact('products', 'suppliers'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'supplier_id' => 'required',
            'delivery_reference' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

      
        $product = Product::find($request->product_id);
        $product->increment('current_stock', $request->quantity);

        return redirect('/inventory')->with('success', 'Stock updated successfully!');
    }
}