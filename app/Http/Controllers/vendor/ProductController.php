<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use App\Models\Products_model;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $vendorId = auth()->id();
        $products = $this->service->listForVendor($vendorId);
        return view('vendor.products.index', compact('products'));
    }

    public function store(Request $request)
{
    // print_r($request->all());
    // die('here');
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'detail' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);


    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }



    $this->service->create($data, auth()->id());

    return redirect()->back()->with('success', 'Product submitted.');
}


    public function edit(Products_model $product)
    {
        return view('vendor.products.edit', compact('product'));
    }

    public function update(Request $request, Products_model $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'detail' => 'nullable|string',
            'price' => 'required|numeric|min:0',
                    'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);
         if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }
        $this->service->update($product, $data);

        return redirect()->route('vendor.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Products_model $product)
    {
        $this->service->delete($product);
        return redirect()->back()->with('success', 'Product deleted.');
    }
}
