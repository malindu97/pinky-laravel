@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container my-5">
    <h2 class="text-center"><i class="fas fa-shopping-basket me-2"></i>Checkout</h2>
    <div class="row g-4">
        <div class="col-lg-6 col-md-12">
            <div class="checkout-card" style="background-color:#fce4ec; padding:30px; border-radius:15px;">
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="{{ old('username', $user->full_name ?? '') }}" required>
                        @error('username')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Delivery Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $user->address ?? '') }}</textarea>
                        @error('address')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact" name="contact" 
                               value="{{ old('contact', $user->phone ?? '') }}" required>
                        @error('contact')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="">--Select Payment--</option>
                            <option value="Cash on Delivery">Cash on Delivery</option>
                            <option value="Online">Online Payment</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-pink w-100"><i class="fas fa-credit-card me-2"></i>Confirm Order</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="cart-summary" style="background-color:#fce4ec; padding:30px; border-radius:15px;">
                <h4>Cart Summary</h4>
                <p><strong>Total Items:</strong> {{ $count }}</p>
                <p><strong>Total Price:</strong> Rs. {{ number_format($total, 2) }}/-</p>
                <hr>
                <ul class="list-group">
                    @foreach($items as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $item['product']->product_title }} ({{ $item['quantity'] }})
                            <span>Rs. {{ number_format($item['subtotal'], 2) }}/-</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection


