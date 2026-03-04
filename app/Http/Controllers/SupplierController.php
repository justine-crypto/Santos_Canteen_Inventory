<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
  
    public function index()
    {
        $suppliers = Supplier::all();
        return view('stock.suppliers', compact('suppliers'));
    }

  
    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_code'  => 'required|unique:suppliers',
            'supplier_name'  => 'required',
            'contact_email'  => 'required|email|unique:suppliers',
            'contact_number' => 'required',
        ]);

        Supplier::create($data);
        return redirect()->back()->with('success', 'Supplier added!');
    }

   
public function show($id)
{
    
    $supplier = Supplier::findOrFail($id);
    
  
    $supplier->load('products');

   
    return view('suppliers.show', compact('supplier'));
}

public function destroy($id)
{
    $supplier = Supplier::findOrFail($id);
    $supplier->delete();

    return redirect('/suppliers')->with('success', 'Supplier successfully removed.');
}
    
}