@extends('layouts.business')

@section('title', 'Business Dashboard')

@section('content')
<div class="content">
    <nav class="navbar navbar-expand-lg mb-4" style="background-color:#f9cfd4ff; border-radius:10px;">
        <div class="container-fluid">
            <h4 class="m-0">Welcome, {{ session('business_name', 'Business') }} 👋</h4>
            <div>
                <a href="{{ route('business.products.create') }}" class="btn btn-primary btn-sm">+ Add New Product</a>
            </div>
        </div>
    </nav>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-center p-4" style="border:none; border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div class="mb-2"><i class="fa-solid fa-box" style="font-size:28px; color:#e37580ff;"></i></div>
                <h5 style="color:#e37580ff; font-weight:600;">Total Products</h5>
                <h3>{{ $totalProducts }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4" style="border:none; border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div class="mb-2"><i class="fa-solid fa-hourglass-half" style="font-size:28px; color:#e37580ff;"></i></div>
                <h5 style="color:#e37580ff; font-weight:600;">Pending Products</h5>
                <h3>{{ $pendingProducts }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4" style="border:none; border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div class="mb-2"><i class="fa-solid fa-cart-shopping" style="font-size:28px; color:#e37580ff;"></i></div>
                <h5 style="color:#e37580ff; font-weight:600;">Total Orders</h5>
                <h3>{{ $totalOrders }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-4" style="border:none; border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
                <div class="mb-2"><i class="fa-solid fa-sack-dollar" style="font-size:28px; color:#a34b56;"></i></div>
                <h5 style="color:#a34b56; font-weight:600;">Total Earnings</h5>
                <h3 style="color:#a34b56;">Rs. {{ number_format($totalEarnings, 2) }}</h3>
                @if($pendingEarnings > 0)
                    <small class="text-muted">Pending: Rs. {{ number_format($pendingEarnings, 2) }}</small>
                @endif
            </div>
        </div>
    </div>

    <h4 class="mb-3"><i class="fa-solid fa-clock-rotate-left"></i> Recent Products</h4>
    <div class="row mb-4">
        @forelse($recentProducts as $product)
            <div class="col-md-2 mb-3">
                <div class="card text-center p-2">
                    @php
                        $productImage = $product->getImageUrl(0);
                        if (!$productImage && $product->product_image1) {
                            $folder = $product->status === 'pending' ? 'pending_images/' : 'product_images/';
                            $productImage = asset('storage/' . $folder . $product->product_image1);
                        }
                    @endphp
                    <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                         style="width:60px; height:60px; object-fit:cover; border-radius:8px;"
                         onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                    <h6 class="mt-2">{{ $product->product_title }}</h6>
                    <span class="badge bg-{{ $product->status == 'approved' ? 'success' : 'warning' }}">{{ $product->status }}</span>
                    <br>
                    <a href="{{ route('business.products.edit', $product->product_id) }}" class="btn btn-sm btn-primary mt-2">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted">No recent products</div>
        @endforelse
    </div>
</div>
@endsection


