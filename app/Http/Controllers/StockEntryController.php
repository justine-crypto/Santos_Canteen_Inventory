<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
  
    public function index()
    {
        $entries = StockEntry::latest()->get();
        $totalEntries = StockEntry::count();
        $totalUnits = StockEntry::sum('quantity');

        return view('stock.index', compact('entries', 'totalEntries', 'totalUnits'));
    }

   
    public function store(Request $request)
{
  
    $request->validate([
        'product_name' => 'required',
        'supplier'     => 'required',
        'quantity'     => 'required|integer'
    ]);
    
    return redirect('/stock')->with('success', 'Stock entry created successfully!');
    
    StockEntry::create([
        'product_name' => $request->product_name,
        'supplier'     => $request->supplier,
        'quantity'     => $request->quantity,
    ]);

   
    return redirect()->back()->with('success', 'New stock has been saved successfully!');
}

   
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required',
            'supplier' => 'required',
            'quantity' => 'required|integer'
        ]);

        $entry = StockEntry::findOrFail($id);
        $entry->update($request->all());

        return redirect('/stock')->with('success', 'Stock updated successfully!');
    }

    
    public function destroy($id)
    {
        $entry = StockEntry::findOrFail($id);
        $entry->delete();

        return redirect()->back()->with('success', 'Stock deleted successfully!');
    }
    public function create()
{
    $products = \App\Models\Product::all();
    $suppliers = \App\Models\Supplier::all();
    
    return view('deliveries.create', compact('products', 'suppliers'));
}
    }