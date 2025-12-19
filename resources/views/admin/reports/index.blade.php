@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<style>
    .nav-tabs .nav-link {
        color: #a34b56;
        border-color: #e1939b;
    }
    .nav-tabs .nav-link:hover {
        color: #7d3941;
        border-color: #a34b56;
    }
    .nav-tabs .nav-link.active {
        background-color: #a34b56;
        border-color: #a34b56;
        color: white;
    }
    .nav-tabs .nav-link.active:hover {
        background-color: #7d3941;
        border-color: #7d3941;
        color: white;
    }
</style>
<div class="container">
    <h2 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Reports</h2>
    
    <!-- Report Type Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'sales' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'sales', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
                <i class="fas fa-dollar-sign me-1"></i>Sales Report
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'products' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'products', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
                <i class="fas fa-box me-1"></i>Product Sales
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'customers' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'customers', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
                <i class="fas fa-users me-1"></i>Customer Report
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'businesses' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'businesses', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
                <i class="fas fa-store me-1"></i>Business Report
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'payments' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'payments']) }}">
                <i class="fas fa-credit-card me-1"></i>Payment Report
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $reportType === 'orders' ? 'active' : '' }}" 
               href="{{ route('admin.reports.index', ['type' => 'orders', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
                <i class="fas fa-shopping-cart me-1"></i>Order Status
            </a>
        </li>
    </ul>
    
    <!-- Date Filter -->
    @if(in_array($reportType, ['sales', 'products', 'customers', 'businesses', 'orders']))
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3">
                <input type="hidden" name="type" value="{{ $reportType }}">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn me-2" style="background-color: #a34b56; border-color: #a34b56; color: white;"><i class="fas fa-filter me-1"></i>Filter</button>
                    <a href="{{ route('admin.reports.index', ['type' => $reportType]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>
    @endif
    
    <!-- Report Content -->
    <div class="card">
        <div class="card-body">
            @if($reportType === 'sales')
                <h4 class="mb-4">Sales Report</h4>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted">Total Revenue</h5>
                                <h3 style="color: #a34b56;">Rs. {{ number_format($data['totalRevenue'] ?? 0, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted">Total Orders</h5>
                                <h3 style="color: #a34b56;">{{ $data['totalOrders'] ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted">Average Order Value</h5>
                                <h3 style="color: #a34b56;">Rs. {{ number_format($data['averageOrderValue'] ?? 0, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if(isset($data['orders']) && $data['orders']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['orders'] as $order)
                                <tr>
                                    <td>#{{ $order->order_id }}</td>
                                    <td>{{ $order->username }}</td>
                                    <td>{{ $order->order_date->format('Y-m-d H:i') }}</td>
                                    <td>Rs. {{ number_format($order->total, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status == 'Completed' ? 'success' : ($order->status == 'Pending' ? 'warning' : 'info') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $data['orders']->appends(request()->query())->links() }}
                </div>
                @else
                    <p class="text-center text-muted">No orders found for the selected period.</p>
                @endif
                
            @elseif($reportType === 'products')
                <h4 class="mb-4">Top Selling Products</h4>
                @if(isset($data['topProducts']) && $data['topProducts']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Product</th>
                                <th>Quantity Sold</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['topProducts'] as $index => $item)
                                <tr>
                                    <td><strong>#{{ $index + 1 }}</strong></td>
                                    <td>{{ $item->product->product_title ?? 'N/A' }}</td>
                                    <td>{{ $item->total_quantity }}</td>
                                    <td>Rs. {{ number_format($item->total_revenue, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-center text-muted">No product sales found for the selected period.</p>
                @endif
                
            @elseif($reportType === 'customers')
                <h4 class="mb-4">Top Customers</h4>
                @if(isset($data['topCustomers']) && $data['topCustomers']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Customer Name</th>
                                <th>Total Orders</th>
                                <th>Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['topCustomers'] as $index => $customer)
                                <tr>
                                    <td><strong>#{{ $index + 1 }}</strong></td>
                                    <td>{{ $customer->username }}</td>
                                    <td>{{ $customer->order_count }}</td>
                                    <td>Rs. {{ number_format($customer->total_spent, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-center text-muted">No customer data found for the selected period.</p>
                @endif
                
            @elseif($reportType === 'businesses')
                <h4 class="mb-4">Business Performance Report</h4>
                @if(isset($data['businesses']) && $data['businesses']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Business Name</th>
                                <th>Email</th>
                                <th>Products</th>
                                <th>Total Revenue</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['businesses'] as $business)
                                <tr>
                                    <td>{{ $business->business_name }}</td>
                                    <td>{{ $business->email }}</td>
                                    <td>{{ $business->products_count }}</td>
                                    <td>Rs. {{ number_format($business->total_revenue ?? 0, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $business->status == 'approved' ? 'success' : ($business->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($business->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-center text-muted">No businesses found.</p>
                @endif
                
            @elseif($reportType === 'payments')
                <h4 class="mb-4">Payment Report</h4>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Payment Status Breakdown</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Count</th>
                                        <th>Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['paymentStatus'] as $status)
                                        <tr>
                                            <td>
                                                <span class="badge bg-{{ $status->payment_status == 'paid' ? 'success' : ($status->payment_status == 'pending' ? 'warning' : ($status->payment_status == 'failed' ? 'danger' : 'secondary')) }}">
                                                    {{ ucfirst($status->payment_status) }}
                                                </span>
                                            </td>
                                            <td>{{ $status->count }}</td>
                                            <td>Rs. {{ number_format($status->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Payment Method Breakdown</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Method</th>
                                        <th>Count</th>
                                        <th>Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['paymentMethod'] as $method)
                                        <tr>
                                            <td>{{ $method->payment_method }}</td>
                                            <td>{{ $method->count }}</td>
                                            <td>Rs. {{ number_format($method->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
            @elseif($reportType === 'orders')
                <h4 class="mb-4">Order Status Report</h4>
                <div class="row mb-4">
                    @foreach($data['orderStatus'] as $status)
                        <div class="col-md-3 mb-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">{{ $status->status }}</h5>
                                    <h3 style="color: #a34b56;">{{ $status->count }}</h3>
                                    <p class="mb-0">Rs. {{ number_format($status->total, 2) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if(isset($data['orders']) && $data['orders']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Payment Status</th>
                                <th>Order Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['orders'] as $order)
                                <tr>
                                    <td>#{{ $order->order_id }}</td>
                                    <td>{{ $order->username }}</td>
                                    <td>{{ $order->order_date->format('Y-m-d H:i') }}</td>
                                    <td>Rs. {{ number_format($order->total, 2) }}</td>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $data['orders']->appends(request()->query())->links() }}
                </div>
                @else
                    <p class="text-center text-muted">No orders found for the selected period.</p>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
