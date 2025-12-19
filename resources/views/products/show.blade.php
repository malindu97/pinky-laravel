@extends('layouts.app')

@section('title', $product->product_title)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            @php
                // Get all product images
                $allImages = [];
                
                // Try to get images from Spatie Media Library
                try {
                    $mediaItems = $product->getMedia('product_images');
                    if ($mediaItems && $mediaItems->count() > 0) {
                        foreach ($mediaItems as $media) {
                            $mediaId = $media->id;
                            $fileName = $media->file_name;
                            $allImages[] = url('/storage/' . $mediaId . '/' . $fileName);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback to old method
                }
                
                // Fallback to old method if no media library images
                if (empty($allImages)) {
                    $folder = $product->status === 'pending' ? 'pending_images/' : 'product_images/';
                    for ($i = 1; $i <= 3; $i++) {
                        $imageField = 'product_image' . $i;
                        if ($product->$imageField) {
                            $allImages[] = asset('storage/' . $folder . $product->$imageField);
                        }
                    }
                }
                
                // If no images found, use placeholder
                if (empty($allImages)) {
                    $allImages[] = asset('storage/images/logo.png');
                }
                
                $mainImage = $allImages[0];
            @endphp
            
            <div class="row">
                <!-- Thumbnail Images on Left -->
                <div class="col-3">
                    <div class="product-thumbnails d-flex flex-column gap-2">
                        @foreach($allImages as $index => $image)
                            <div class="thumbnail-wrapper {{ $index === 0 ? 'active' : '' }}" data-image-index="{{ $index }}">
                                <img src="{{ $image }}" 
                                     class="img-fluid rounded cursor-pointer thumbnail-img" 
                                     alt="Product Image {{ $index + 1 }}"
                                     style="border: 2px solid {{ $index === 0 ? '#a34b56' : '#dee2e6' }}; cursor: pointer; transition: all 0.3s;"
                                     onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';"
                                     onclick="changeMainImage({{ $index }}, '{{ $image }}')">
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Main Image Display -->
                <div class="col-9">
                    <div class="main-image-wrapper">
                        <img id="main-product-image" 
                             src="{{ $mainImage }}" 
                             class="img-fluid rounded" 
                             alt="{{ $product->product_title }}"
                             style="width: 100%; height: auto; border: 1px solid #dee2e6;"
                             onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h1>{{ $product->product_title }}</h1>
            <p class="text-muted">Category: {{ $product->category->category_title ?? 'N/A' }}</p>
            <p class="text-muted">Brand: {{ $product->brand->brand_title ?? 'N/A' }}</p>
            <h3 class="text-primary">Rs. {{ number_format($product->product_price, 2) }}</h3>
            <p>{{ $product->product_description }}</p>
            
            <form action="{{ route('cart.add', $product->product_id) }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-pink btn-lg">
                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                </button>
            </form>
            
            <a href="{{ route('home') }}" class="btn btn-beige btn-lg mt-2">
                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .product-thumbnails {
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .thumbnail-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .thumbnail-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.7;
    }
    
    .thumbnail-img:hover {
        opacity: 1;
        transform: scale(1.05);
    }
    
    .thumbnail-wrapper.active .thumbnail-img {
        opacity: 1;
        border-color: #a34b56 !important;
    }
    
    .main-image-wrapper {
        height: 100%;
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    #main-product-image {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }
    
    .cursor-pointer {
        cursor: pointer;
    }
    
    /* Make the thumbnail column match main image height */
    .col-3 {
        display: flex;
        flex-direction: column;
    }
    
    .col-9 {
        display: flex;
        flex-direction: column;
    }
</style>
@endpush

@push('scripts')
<script>
    // Store all images in JavaScript array
    const productImages = @json($allImages);
    
    function changeMainImage(index, imageUrl) {
        // Update main image
        document.getElementById('main-product-image').src = imageUrl;
        
        // Update active thumbnail
        document.querySelectorAll('.thumbnail-wrapper').forEach((wrapper, i) => {
            const img = wrapper.querySelector('.thumbnail-img');
            if (i === index) {
                wrapper.classList.add('active');
                img.style.borderColor = '#a34b56';
                img.style.opacity = '1';
            } else {
                wrapper.classList.remove('active');
                img.style.borderColor = '#dee2e6';
                img.style.opacity = '0.7';
            }
        });
    }
</script>
@endpush
@endsection


