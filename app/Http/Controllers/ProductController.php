<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // show with category + brand
        return Product::with(['category', 'brand'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'img' => 'nullable',
            'details' => 'nullable',
            'buy_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'stock' => 'required|integer',

            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
        ]);

        return Product::create($data);
    }

    public function show($id)
    {
        return Product::with(['category', 'brand'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->all());

        return $product;
    }

    public function destroy($id)
    {
        return Product::destroy($id);
    }
}
