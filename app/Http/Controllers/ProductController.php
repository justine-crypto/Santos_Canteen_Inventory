<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Importante kini aron makita ang imong Database Model

class ProductController extends Controller
{
    // Kini ang mag-load sa imong Inventory Table
    public function index()
    {
        // Kuhaon ang tanang data sa produkto
        $products = Product::all();
        
        // Siguruha nga ang index.blade.php naa sa resources/views/
        // Kung naa sa sulod sa 'stock' folder, usba ni sa 'stock.index'
        return view('stock.index', compact('products'));
    }

    // Kini ang mag-save sa bag-ong produkto gikan sa imong Modal form
    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|unique:products',
            'product_name' => 'required',
            'price'        => 'required|numeric',
            'current_stock'=> 'required|integer',
        ]);

        Product::create($request->all());

        return redirect('/inventory')->with('success', 'Product added successfully!');
    }

    // Ilisdi ang 'manage' og 'details'
public function details($id)
{
    $product = Product::findOrFail($id);
    return view('inventory.details', compact('product'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'product_name' => 'required',
        'price' => 'required|numeric',
        'current_stock' => 'required|integer',
    ]);

    $product = Product::findOrFail($id);
    $product->update($request->all());

    return redirect('/inventory')->with('success', 'Product updated successfully!');
}
public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect('/inventory')->with('success', 'Product deleted successfully!');
}
}