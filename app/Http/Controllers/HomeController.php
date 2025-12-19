<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'approved');
        
        // Search functionality - search in title, keywords, and description
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('product_title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_keywords', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_description', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('brand')) {
            $query->where('brand_id', $request->brand);
        }
        
        // Only randomize if no filters are applied
        if (!$request->has('search') && !$request->has('category') && !$request->has('brand')) {
            $products = $query->inRandomOrder()->paginate(18);
        } else {
            $products = $query->paginate(18);
        }
        
        $categories = Category::all();
        $brands = Brand::all();
        
        $bannerImages = [
            'banner1.jpg',
            'banner2.jpg',
            'banner3.jpg',
            'banner4.jpg',
        ];
        shuffle($bannerImages);
        
        return view('home', compact('products', 'categories', 'brands', 'bannerImages'));
    }

    public function products(Request $request)
    {
        $query = Product::where('status', 'approved');
        
        // Search functionality - search in title, keywords, and description
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('product_title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_keywords', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_description', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('brand')) {
            $query->where('brand_id', $request->brand);
        }
        
        // Sort products by latest first
        $products = $query->latest()->paginate(18);
        
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('products.index', compact('products', 'categories', 'brands'));
    }
}


