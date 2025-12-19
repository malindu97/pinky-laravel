<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Pinky</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .admin-button {
            width: 180px;
            background-color: #a34b56ff !important;
            border: 1px solid #e37580ff;
            transition: all 0.2s ease-in-out;
        }

        .admin-button:hover {
            background-color: #7d3941ff !important;
        }

        .admin-button a {
            font-weight: 500;
            color: white;
            text-decoration: none;
        }

        .logout-button {
            width: 180px;
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
        }

        .logout-button:hover {
            background-color: #c82333 !important;
        }

        .footer {
            background-color: #a34b56ff;
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }
        
        /* Pagination Styling */
        .pagination {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .pagination .page-link {
            color: #a34b56;
            border-color: #e1939b;
        }
        
        .pagination .page-link:hover {
            color: #7d3941;
            background-color: #f9e6eb;
            border-color: #a34b56;
        }
        
        .pagination .page-item.active .page-link {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }
        
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
            border-color: #dee2e6;
            cursor: not-allowed;
        }
        
        /* Theme-colored Buttons */
        .btn-primary {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }
        .btn-primary:hover {
            background-color: #7d3941;
            border-color: #7d3941;
            color: white;
        }
        .btn-outline-secondary {
            color: #a34b56;
            border-color: #e1939b;
        }
        .btn-outline-secondary:hover {
            background-color: #e1939b;
            border-color: #e1939b;
            color: white;
        }
        .btn-success {
            background-color: #a34b56;
            border-color: #a34b56;
            color: white;
        }
        .btn-success:hover {
            background-color: #7d3941;
            border-color: #7d3941;
            color: white;
        }
        .btn-warning {
            background-color: #e37580;
            border-color: #e37580;
            color: white;
        }
        .btn-warning:hover {
            background-color: #ce8890;
            border-color: #ce8890;
            color: white;
        }
        .btn-danger {
            background-color: #d9534f;
            border-color: #d9534f;
            color: white;
        }
        .btn-danger:hover {
            background-color: #c9302c;
            border-color: #c9302c;
            color: white;
        }
        
        /* Theme-colored Badges */
        .badge.bg-success {
            background-color: #a34b56 !important;
        }
        .badge.bg-warning {
            background-color: #e37580 !important;
        }
        .badge.bg-danger {
            background-color: #d9534f !important;
        }
        .badge.bg-info {
            background-color: #ce8890 !important;
        }
        .badge.bg-secondary {
            background-color: #e1939b !important;
        }
    </style>
</head>

<body>
    <div class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg navbar-light" style="background-color:#a34b56ff;">
            <div class="container-fluid d-flex align-items-center justify-content-between">
                <!-- Logo on the left -->
                <div>
                <img src="{{ asset('storage/images/logo.png') }}" alt="Logo" class="logo" style="width:60px; height:auto;">
                <span class="fw-bold text-white fs-3">PINKY</span>
                </div>
                <!-- Welcome and Logout on the right -->
                <div class="d-flex align-items-center">
                    <span class="nav-link text-light me-3 mb-0">Welcome Admin</span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn logout-button m-1 text-light">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- <div class="bg-light">
            <h3 class="text-center p-2">Manage Details</h3>
        </div> -->

        <div class="row m-0">
            <div class="col-md-12 p-1 d-flex align-items-center" style="background-color:#e37580ff;">
                <!-- <div class="p-3 text-center" style="width: 15%;">
                    <img src="{{ asset('storage/images/Admin.webp') }}" alt="Admin" style="width:100px; height:100px;">
                    <p class="text-light mt-2 mb-0">Admin</p>
                </div> -->
                <div class="p-2">
                    <div class="row m-0">
                        <div class="col-md-12 d-flex flex-wrap justify-content-center mb-2">
                            <button class="btn admin-button m-1"><a href="{{ route('admin.dashboard') }}">Dashboard</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.products.create') }}">Insert Product</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.products.index') }}">View Products</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.products.pending') }}">Pending Products</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.categories.create') }}">Insert Category</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.categories.index') }}">View Categories</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.brands.create') }}">Insert Brand</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.brands.index') }}">View Brands</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.orders.index') }}">All Orders</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.users.index') }}">List Users</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.businesses.index') }}">Manage Businesses</a></button>
                            <button class="btn admin-button m-1"><a href="{{ route('admin.reports.index') }}">Reports</a></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container my-3 flex-grow-1">
            @yield('content')
        </div>

        <div class="p-3 text-center footer mt-auto">
            <p class="mb-0 text-light">2025 Pinky Website. All rights reserved.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- SweetAlert Toast Notifications -->
    @include('components.sweetalert-toast')
    @stack('scripts')
</body>

</html>
