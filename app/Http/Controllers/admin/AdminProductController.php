<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Products_model;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Products_model::with('vendor')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function approve(Products_model $product)
    {
        $product->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Product approved.');
    }

    public function reject(Products_model $product)
    {
        $product->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Product rejected.');
    }

    public function destroy(Products_model $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted.');
    }
}
