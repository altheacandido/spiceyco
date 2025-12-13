<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index()
{
        $products = Product::orderBy('id', 'asc')->paginate(5);

        return view('admin.manageproducts', compact('products'));
}


    public function create()  { return view('admin.products.create'); }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'sku'           => ['required','string','max:100','unique:products,sku'],
            'current_price' => ['required','numeric','min:0'],
        ]);
        Product::create($data);
        return redirect()->route('admin.manageproducts')->with('success','Product created.');
    }
    public function edit(\App\Models\Product $product)   { return view('admin.products.edit', compact('product')); }
    public function update(Request $request, \App\Models\Product $product)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'sku'           => ['required','string','max:100','unique:products,sku,'.$product->id],
            'current_price' => ['required','numeric','min:0'],
        ]);
        $product->update($data);
        return redirect()->route('admin.manageproducts')->with('success','Product updated.');
    }
    public function destroy(\App\Models\Product $product)
    {
        $product->delete();
        return redirect()->route('admin.manageproducts')->with('success','Product deleted.');
    }
}
