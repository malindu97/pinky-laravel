@extends('layouts.business')

@section('title', 'My Products')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Products</h2>
        <a href="{{ route('business.products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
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
                        <td>
                            <span class="badge bg-{{ $product->status == 'approved' ? 'success' : 'warning' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                        <td>Rs. {{ number_format($product->product_price, 2) }}</td>
                        <td>{{ $product->date->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('business.products.edit', $product->product_id) }}" class="btn btn-sm btn-primary">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No products added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $products->links() }}
</div>
@endsection


