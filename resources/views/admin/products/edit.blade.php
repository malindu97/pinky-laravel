@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Back to Products</a>
    </div>
    
    <form action="{{ route('admin.products.update', $product->product_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">Product Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="product_title" class="form-label">Product Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('product_title') is-invalid @enderror" 
                                   id="product_title" name="product_title" 
                                   value="{{ old('product_title', $product->product_title) }}" required>
                            @error('product_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="product_description" class="form-label">Description</label>
                            <textarea class="form-control @error('product_description') is-invalid @enderror" 
                                      id="product_description" name="product_description" 
                                      rows="4">{{ old('product_description', $product->product_description) }}</textarea>
                            @error('product_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="product_keywords" class="form-label">Keywords</label>
                            <input type="text" class="form-control @error('product_keywords') is-invalid @enderror" 
                                   id="product_keywords" name="product_keywords" 
                                   value="{{ old('product_keywords', $product->product_keywords) }}" 
                                   placeholder="e.g., electronics, mobile, smartphone">
                            <small class="form-text text-muted">Separate keywords with commas</small>
                            @error('product_keywords')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->category_id }}" 
                                                    {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                                {{ $category->category_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="brand_id" class="form-label">Brand <span class="text-danger">*</span></label>
                                    <select class="form-select @error('brand_id') is-invalid @enderror" 
                                            id="brand_id" name="brand_id" required>
                                        <option value="">Select Brand</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->brand_id }}" 
                                                    {{ old('brand_id', $product->brand_id) == $brand->brand_id ? 'selected' : '' }}>
                                                {{ $brand->brand_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('brand_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="product_price" class="form-label">Price (Rs.) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                            <input type="number" step="0.01" min="0" 
                                   class="form-control @error('product_price') is-invalid @enderror" 
                                   id="product_price" name="product_price" 
                                   value="{{ old('product_price', $product->product_price) }}" required>
                            @error('product_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">Product Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="product_image1" class="form-label">Main Image</label>
                            @php
                                $firstImage = $product->getImageUrl(0);
                            @endphp
                            @if($firstImage)
                                <div class="mb-2">
                                    <img src="{{ $firstImage }}" 
                                         alt="Current Image" class="img-thumbnail" style="max-width: 100%; max-height: 150px; object-fit: cover;">
                                    <p class="small text-muted mb-2">Current Image</p>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('product_image1') is-invalid @enderror" 
                                   id="product_image1" name="product_image1" 
                                   accept="image/*">
                            @error('product_image1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Leave empty to keep current. Max size: 2MB</small>
                        </div>

                        <div class="mb-3">
                            <label for="product_image2" class="form-label">Image 2</label>
                            @php
                                $secondImage = $product->getImageUrl(1);
                            @endphp
                            @if($secondImage)
                                <div class="mb-2">
                                    <img src="{{ $secondImage }}" 
                                         alt="Current Image" class="img-thumbnail" style="max-width: 100%; max-height: 150px; object-fit: cover;">
                                    <p class="small text-muted mb-2">Current Image</p>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('product_image2') is-invalid @enderror" 
                                   id="product_image2" name="product_image2" 
                                   accept="image/*">
                            @error('product_image2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Leave empty to keep current. Max size: 2MB</small>
                        </div>

                        <div class="mb-3">
                            <label for="product_image3" class="form-label">Image 3</label>
                            @php
                                $thirdImage = $product->getImageUrl(2);
                            @endphp
                            @if($thirdImage)
                                <div class="mb-2">
                                    <img src="{{ $thirdImage }}" 
                                         alt="Current Image" class="img-thumbnail" style="max-width: 100%; max-height: 150px; object-fit: cover;">
                                    <p class="small text-muted mb-2">Current Image</p>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('product_image3') is-invalid @enderror" 
                                   id="product_image3" name="product_image3" 
                                   accept="image/*">
                            @error('product_image3')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Leave empty to keep current. Max size: 2MB</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
    </form>
</div>

@endsection

