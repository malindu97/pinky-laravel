@extends('layouts.admin')

@section('title', 'View Products')

@section('content')
<div class="container">
    <h2 class="mb-4">All Products</h2>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->product_id }}</td>
                        <td>
                            @php
                                $productImage = $product->getImageUrl(0);
                                if (!$productImage && $product->product_image1) {
                                    $folder = $product->status === 'pending' ? 'pending_images/' : 'product_images/';
                                    $productImage = asset('storage/' . $folder . $product->product_image1);
                                }
                            @endphp
                            <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                                 width="60" height="60" class="rounded" style="object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                        </td>
                        <td>{{ $product->product_title }}</td>
                        <td>{{ $product->category->category_title ?? 'N/A' }}</td>
                        <td>{{ $product->brand->brand_title ?? 'N/A' }}</td>
                        <td>Rs. {{ number_format($product->product_price, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $product->status == 'approved' ? 'success' : ($product->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product->product_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $products->links() }}
</div>
@endsection


