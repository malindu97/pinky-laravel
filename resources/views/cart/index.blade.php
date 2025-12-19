@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4"><i class="fas fa-shopping-cart me-2"></i>Your Cart</h2>

    @if(empty($items))
        <p class="text-center" style="font-size: 1.2rem; color: #a34b56ff;">
            Your cart is empty. <a href="{{ route('home') }}">Continue shopping</a>.
        </p>
    @else
        <div class="row">
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="table-responsive">
                    <table class="table align-middle text-center">
                        <thead style="background-color:#a34b56ff; color:#fff;">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Price (Rs.)</th>
                                <th>Quantity</th>
                                <th>Subtotal (Rs.)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="d-flex align-items-center gap-2">
                                        @php
                                            $productImage = $item['product']->getImageUrl(0);
                                            if (!$productImage && $item['product']->product_image1) {
                                                $folder = $item['product']->status === 'pending' ? 'pending_images/' : 'product_images/';
                                                $productImage = asset('storage/' . $folder . $item['product']->product_image1);
                                            }
                                        @endphp
                                        <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                                             class="product-img" style="width:80px; height:80px; object-fit:cover; border-radius:8px;"
                                             onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                                        <span>{{ $item['product']->product_title }}</span>
                                    </td>
                                    <td>{{ number_format($item['product']->product_price, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item['product']->product_id) }}" method="POST" class="d-flex justify-content-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                                   class="form-control" style="width:60px; text-align:center;">
                                            <button type="submit" class="btn btn-pink btn-sm"><i class="fas fa-sync"></i></button>
                                        </form>
                                    </td>
                                    <td>{{ number_format($item['subtotal'], 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item['product']->product_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-beige btn-sm"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="cart-summary" style="background-color:#f9cfd4ff; padding:20px; border-radius:12px;">
                    <h4 class="mb-3">Cart Summary</h4>
                    <p><strong>Total Items:</strong> {{ $count }}</p>
                    <p><strong>Total Price:</strong> Rs. {{ number_format($total, 2) }}/-</p>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-pink btn-lg w-100 mt-3">Proceed to Checkout</a>
                    <a href="{{ route('home') }}" class="btn btn-beige btn-lg w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection


