<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_title' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'product_keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_image1' => 'required|image|max:2048',
            'product_image2' => 'nullable|image|max:2048',
            'product_image3' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'product_title', 'product_description', 'product_keywords',
            'category_id', 'brand_id', 'product_price'
        ]);

        $data['status'] = 'approved';

        $product = Product::create($data);

        // Handle image uploads using Spatie Media Library
        if ($request->hasFile('product_image1')) {
            $product->addMediaFromRequest('product_image1')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image2')) {
            $product->addMediaFromRequest('product_image2')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image3')) {
            $product->addMediaFromRequest('product_image3')
                ->toMediaCollection('product_images');
        }

        // Refresh the product to ensure media is loaded
        $product->refresh();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'product_title' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'product_keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_image1' => 'nullable|image|max:2048',
            'product_image2' => 'nullable|image|max:2048',
            'product_image3' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'product_title', 'product_description', 'product_keywords',
            'category_id', 'brand_id', 'product_price'
        ]);

        $product->update($data);

        // Handle image uploads using Spatie Media Library
        // Replace existing images if new ones are uploaded
        if ($request->hasFile('product_image1')) {
            // Clear existing first image if it exists
            $firstMedia = $product->getMedia('product_images')->first();
            if ($firstMedia) {
                $firstMedia->delete();
            }
            $product->addMediaFromRequest('product_image1')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image2')) {
            // Get second image if it exists
            $mediaItems = $product->getMedia('product_images');
            if (isset($mediaItems[1])) {
                $mediaItems[1]->delete();
            }
            $product->addMediaFromRequest('product_image2')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image3')) {
            // Get third image if it exists
            $mediaItems = $product->getMedia('product_images');
            if (isset($mediaItems[2])) {
                $mediaItems[2]->delete();
            }
            $product->addMediaFromRequest('product_image3')
                ->toMediaCollection('product_images');
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete all media associated with the product
        $product->clearMediaCollection('product_images');
        
        $product->delete();
        
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}


