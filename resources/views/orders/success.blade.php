@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="container my-5">
    <div class="success-container" style="max-width:600px; margin:80px auto; padding:40px; background:#fff; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.15); text-align:center;">
        <i class="fas fa-check-circle" style="font-size:80px; color:#ce8890ff; margin-bottom:20px;"></i>
        <h1 style="color:#7d3941ff;">Thank You!</h1>
        <p style="color:#4b1248; font-size:1rem; margin-bottom:20px;">Your order has been successfully placed.</p>
        <a href="{{ route('home') }}" class="btn btn-pink"><i class="fas fa-shopping-bag me-2"></i>Continue Shopping</a>

        <div class="order-summary" style="text-align:left; margin-top:30px; padding:20px; background:#f9e6eb; border-radius:10px;">
            <h5 style="color:#a34b56ff; margin-bottom:15px;">Order Summary</h5>
            <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
            <p><strong>Name:</strong> {{ $order->username }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p><strong>Contact:</strong> {{ $order->contact }}</p>
            <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
            <p><strong>Payment Status:</strong> 
                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'pending' ? 'warning' : ($order->payment_status == 'failed' ? 'danger' : 'secondary')) }}">
                    {{ ucfirst($order->payment_status ?? 'pending') }}
                </span>
            </p>
            <p><strong>Total Paid:</strong> Rs. {{ number_format($order->total, 2) }}/-</p>
        </div>
    </div>
</div>
@endsection


