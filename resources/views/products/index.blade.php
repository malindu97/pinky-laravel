@extends('layouts.app')

@section('title', 'All Products - Pinky E-Commerce')

@section('content')
<div class="container-fluid p-0" style="overflow-x: hidden;">
    <div class="row px-1 mt-4">
        <div class="col-md-10">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color: #a34b56;"><i class="fas fa-box me-2"></i>All Products</h2>
                <div>
                    <span class="text-muted">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
                </div>
            </div>

            <!-- Search Results Message -->
            @if(request('search'))
                <div class="alert alert-info mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-search me-2"></i>
                        Search results for "<strong>{{ request('search') }}</strong>" - {{ $products->total() }} product(s) found
                    </div>
                    <a href="{{ route('products.index', request()->except('search')) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-times me-1"></i>Clear Search
                    </a>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="row">
                @forelse($products as $product)
                    <div class="col-sm-6 col-md-3 col-lg-2 mb-3">
                        <div class="card h-100" style="transition: transform 0.2s; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <div style="overflow: hidden;">
                                @php
                                    $productImage = $product->getImageUrl(0);
                                    if (!$productImage && $product->product_image1) {
                                        $folder = $product->status === 'pending' ? 'pending_images/' : 'product_images/';
                                        $productImage = asset('storage/' . $folder . $product->product_image1);
                                    }
                                @endphp
                                <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                                     class="card-img-top" alt="{{ $product->product_title }}"
                                     style="height: 200px; object-fit: cover; transition: transform 0.3s;"
                                     onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title" style="font-size: 0.95rem; min-height: 40px;">{{ Str::limit($product->product_title, 40) }}</h5>
                                    <p class="card-text text-muted" style="font-size: 0.85rem; min-height: 40px;">{{ Str::limit($product->product_description, 50) }}</p>
                                    <p class="card-text"><strong style="color: #a34b56; font-size: 1.1rem;">Rs. {{ number_format($product->product_price, 2) }}</strong></p>
                                </div>
                                <div>
                                    <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn w-100" style="background-color: #a34b56; color: white;">Add to cart</button>
                                    </form>
                                    <a href="{{ route('products.show', $product->product_id) }}" class="btn btn-outline-secondary w-100">View more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-box-open fa-3x mb-3" style="color: #a34b56;"></i>
                            <h5>No products found!</h5>
                            <p class="text-muted">Try adjusting your search or filters.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if(method_exists($products, 'links'))
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-2 p-0" style="background-color:#e1939bff;">
            <!-- Brands -->
            <ul class="navbar-nav me-auto text-center">
                <li class="nav-item" style="background-color:#e37580ff; color:#fff;">
                    <a href="#" class="nav-link text-light">
                        <h6>Delivery Brands</h6>
                    </a>
                </li>
                @foreach($brands as $brand)
                    <li class="nav-item">
                        <a href="{{ route('products.index', array_merge(request()->only(['search', 'category']), ['brand' => $brand->brand_id])) }}" class="nav-link text-light">
                            {{ $brand->brand_title }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <!-- Categories -->
            <ul class="navbar-nav me-auto text-center">
                <li class="nav-item" style="background-color:#e37580ff; color:#fff;">
                    <a href="#" class="nav-link text-light">
                        <h6>Categories</h6>
                    </a>
                </li>
                @foreach($categories as $category)
                    <li class="nav-item">
                        <a href="{{ route('products.index', array_merge(request()->only(['search', 'brand']), ['category' => $category->category_id])) }}" class="nav-link text-light">
                            {{ $category->category_title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    }
</style>
@endsection
