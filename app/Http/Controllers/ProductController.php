<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['category', 'brand', 'business'])
            ->where('status', 'approved')
            ->findOrFail($id);
        
        return view('products.show', compact('product'));
    }
}


