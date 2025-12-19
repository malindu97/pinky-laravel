@extends('layouts.app')

@section('title', 'Pinky E-Commerce - Home')

@section('content')
<div class="container-fluid p-0" style="overflow-x: hidden;">
    <div class="row px-1 mt-4">
        <div class="col-md-10">
            <!-- Banner Carousel -->
            <div id="bannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($bannerImages as $index => $banner)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/product_images/' . $banner) }}" class="d-block w-100" 
                                 alt="Banner {{ $index + 1 }}" style="height: 450px; object-fit: cover; border-radius: 16px;">
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>

            <!-- Search Results Message -->
            @if(request('search'))
                <div class="alert alert-info mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-search me-2"></i>
                        Search results for "<strong>{{ request('search') }}</strong>" - {{ $products->total() }} product(s) found
                    </div>
                    <a href="{{ route('home', request()->except('search')) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-times me-1"></i>Clear Search
                    </a>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="row">
                @forelse($products as $product)
                    <div class="col-sm-6 col-md-3 col-lg-2 mb-3">
                        <div class="card">
                            @php
                                $productImage = $product->getImageUrl(0);
                                if (!$productImage && $product->product_image1) {
                                    $folder = $product->status === 'pending' ? 'pending_images/' : 'product_images/';
                                    $productImage = asset('storage/' . $folder . $product->product_image1);
                                }
                            @endphp
                            <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                                 class="card-img-top" alt="{{ $product->product_title }}"
                                 style="height: 200px; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <h5 class="card-title">{{ $product->product_title }}</h5>
                                <p class="card-text">{{ Str::limit($product->product_description, 50) }}</p>
                                <p class="card-text"><strong>Rs. {{ number_format($product->product_price, 2) }}</strong></p>
                                <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-pink w-100">Add to cart</button>
                                </form>
                                <a href="{{ route('products.show', $product->product_id) }}" class="btn btn-beige w-100">View more</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <h5 class="text-center">No products found!</h5>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if(method_exists($products, 'links'))
                <div class="mt-4">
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
                        <a href="{{ route('home', array_merge(request()->only(['search', 'category']), ['brand' => $brand->brand_id])) }}" class="nav-link text-light">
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
                        <a href="{{ route('home', array_merge(request()->only(['search', 'brand']), ['category' => $category->category_id])) }}" class="nav-link text-light">
                            {{ $category->category_title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection


