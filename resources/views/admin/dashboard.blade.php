@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container my-3">
    <h2 class="text-center mb-4" style="color:#ce8890ff;">Admin Dashboard Overview</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #ce8890ff;">
                <div class="card-body">
                    <i class="fas fa-users fa-3x mb-2" style="color:#ce8890ff;"></i>
                    <h5 class="card-title">Total Customers</h5>
                    <p class="card-text fs-4">{{ $totalUsers }}</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm" style="background-color:#ce8890ff; color:white;">View Users</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #ce8890ff;">
                <div class="card-body">
                    <i class="fas fa-store fa-3x mb-2" style="color:#ce8890ff;"></i>
                    <h5 class="card-title">Total Businesses</h5>
                    <p class="card-text fs-4">{{ $totalBusinesses }}</p>
                    <a href="{{ route('admin.businesses.index') }}" class="btn btn-sm" style="background-color:#ce8890ff; color:white;">View Businesses</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #ce8890ff;">
                <div class="card-body">
                    <i class="fas fa-box fa-3x mb-2" style="color:#ce8890ff;"></i>
                    <h5 class="card-title">Total Products</h5>
                    <p class="card-text fs-4">{{ $totalProducts }}</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm" style="background-color:#ce8890ff; color:white;">View Products</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #ffc107;">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x mb-2" style="color:#ffc107;"></i>
                    <h5 class="card-title">Pending Products</h5>
                    <p class="card-text fs-4">{{ $totalPendingProducts }}</p>
                    <a href="{{ route('admin.products.pending') }}" class="btn btn-sm btn-warning">Review Pending</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #28a745;">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fa-3x mb-2" style="color:#28a745;"></i>
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text fs-4">{{ $totalOrders }}</p>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-success">View Orders</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm" style="border-top: 5px solid #a34b56;">
                <div class="card-body">
                    <i class="fas fa-dollar-sign fa-3x mb-2" style="color:#a34b56;"></i>
                    <h5 class="card-title">Total Sales</h5>
                    <p class="card-text fs-4">Rs. {{ number_format($totalSales ?? 0, 2) }}</p>
                    <a href="{{ route('admin.reports.index', ['type' => 'sales']) }}" class="btn btn-sm" style="background-color:#a34b56; color:white;">View Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


