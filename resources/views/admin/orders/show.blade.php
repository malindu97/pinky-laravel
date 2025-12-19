@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Order Details #{{ $order->order_id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            @php
                                                $productImage = $item->product->getImageUrl(0);
                                                if (!$productImage && $item->product->product_image1) {
                                                    $folder = $item->product->status === 'pending' ? 'pending_images/' : 'product_images/';
                                                    $productImage = asset('storage/' . $folder . $item->product->product_image1);
                                                }
                                            @endphp
                                            <img src="{{ $productImage ?: asset('storage/images/logo.png') }}" 
                                                 width="50" height="50" class="rounded" style="object-fit: cover;"
                                                 onerror="this.onerror=null; this.src='{{ asset('storage/images/logo.png') }}';">
                                        </td>
                                        <td>{{ $item->product->product_title }}</td>
                                        <td>Rs. {{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $order->username }}</p>
                    <p><strong>Contact:</strong> {{ $order->contact }}</p>
                    <p><strong>Address:</strong> {{ $order->address }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #{{ $order->order_id }}</p>
                    <p><strong>Order Date:</strong> {{ $order->order_date->format('Y-m-d H:i') }}</p>
                    <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
                    <p><strong>Payment Status:</strong> 
                        <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'pending' ? 'warning' : ($order->payment_status == 'failed' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst($order->payment_status ?? 'pending') }}
                        </span>
                    </p>
                    <p><strong>Order Status:</strong> 
                        <span class="badge bg-{{ $order->status == 'Completed' ? 'success' : ($order->status == 'Pending' ? 'warning' : ($order->status == 'Processing' ? 'info' : 'danger')) }}">
                            {{ $order->status }}
                        </span>
                    </p>
                    <p><strong>Total Items:</strong> {{ $order->items->sum('quantity') }}</p>
                    <hr>
                    <p class="mb-0"><strong>Total Amount:</strong> <span class="text-primary fs-5">Rs. {{ number_format($order->total, 2) }}</span></p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.updateStatus', $order->order_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
