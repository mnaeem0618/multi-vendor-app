<?php

namespace App\Http\Controllers;

use App\Models\Products_model;

class Home extends Controller
{
    public function index()
    {
        $products = Products_model::with('vendor')
            ->where('status', 'approved')
            ->latest()
            ->paginate(12);

        // point to your blade file: resources/views/pages/index.blade.php
        return view('pages.index', compact('products'));
    }
}
