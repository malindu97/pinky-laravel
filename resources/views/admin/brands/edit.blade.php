@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Brand</h2>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary">Back to Brands</a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Brand Information</h5>
                </div>
                <div class="card-body">
    <form action="{{ route('admin.brands.update', $brand->brand_id) }}" method="POST">
        @csrf
        @method('PUT')
        
                <div class="mb-3">
                    <label for="brand_title" class="form-label">Brand Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('brand_title') is-invalid @enderror" 
                           id="brand_title" name="brand_title" 
                           value="{{ old('brand_title', $brand->brand_title) }}" required>
                    @error('brand_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="brand_description" class="form-label">Description</label>
                    <textarea class="form-control @error('brand_description') is-invalid @enderror" 
                              id="brand_description" name="brand_description" 
                                      rows="4">{{ old('brand_description', $brand->brand_description) }}</textarea>
                    @error('brand_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Brand</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
</div>
@endsection

