@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Category</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Back to Categories</a>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Category Information</h5>
                </div>
                <div class="card-body">
    <form action="{{ route('admin.categories.update', $category->category_id) }}" method="POST">
        @csrf
        @method('PUT')
        
                <div class="mb-3">
                    <label for="category_title" class="form-label">Category Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('category_title') is-invalid @enderror" 
                           id="category_title" name="category_title" 
                           value="{{ old('category_title', $category->category_title) }}" required>
                    @error('category_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="category_description" class="form-label">Description</label>
                    <textarea class="form-control @error('category_description') is-invalid @enderror" 
                              id="category_description" name="category_description" 
                                      rows="4">{{ old('category_description', $category->category_description) }}</textarea>
                    @error('category_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
</div>
@endsection

