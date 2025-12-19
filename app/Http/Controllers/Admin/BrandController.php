<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_title' => 'required|string|max:255|unique:brands,brand_title',
            'brand_description' => 'nullable|string',
        ]);

        Brand::create($request->only(['brand_title', 'brand_description']));

        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand created successfully!');
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        
        $request->validate([
            'brand_title' => 'required|string|max:255|unique:brands,brand_title,' . $id . ',brand_id',
            'brand_description' => 'nullable|string',
        ]);

        $brand->update($request->only(['brand_title', 'brand_description']));

        return redirect()->route('admin.brands.index')
            ->with('success', 'Brand updated successfully!');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Brand deleted successfully!');
    }
}


