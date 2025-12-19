@extends('layouts.admin')

@section('title', 'Pending Products')

@section('content')
<div class="container">
    <h2 class="mb-4">Pending Products for Approval</h2>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Business</th>
                    <th>Price</th>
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
                        <td>{{ $product->business->business_name ?? 'N/A' }}</td>
                        <td>Rs. {{ number_format($product->product_price, 2) }}</td>
                        <td>
                            <form action="{{ route('admin.products.approve', $product->product_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <form action="{{ route('admin.products.reject', $product->product_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No pending products</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $products->links() }}
</div>
@endsection


