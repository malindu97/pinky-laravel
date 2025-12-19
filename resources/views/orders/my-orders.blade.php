@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-shopping-bag me-2"></i>My Orders</h2>
    
    @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->order_id }}</strong></td>
                            <td>{{ $order->order_date->format('M d, Y H:i') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $order->items->count() }} item(s)</span>
                            </td>
                            <td><strong>Rs. {{ number_format($order->total, 2) }}</strong></td>
                            <td>{{ $order->payment_method }}</td>
                            <td>
                                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'pending' ? 'warning' : ($order->payment_status == 'failed' ? 'danger' : 'secondary')) }}">
                                    {{ ucfirst($order->payment_status ?? 'pending') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'Completed' ? 'success' : ($order->status == 'Pending' ? 'warning' : ($order->status == 'Processing' ? 'info' : 'danger')) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.success', $order->order_id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-shopping-bag fa-3x mb-3" style="color: #a34b56;"></i>
            <h5>No orders found</h5>
            <p>You haven't placed any orders yet.</p>
            <a href="{{ route('home') }}" class="btn btn-pink mt-3">
                <i class="fas fa-shopping-cart me-2"></i>Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
