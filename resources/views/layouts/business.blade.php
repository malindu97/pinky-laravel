<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Business Panel') - Pinky</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Poppins', sans-serif; background:#fff7f8; }
        .dashboard-wrapper { display:flex; min-height:100vh; }
        .sidebar { width:250px; background:#e1939bff; color:white; padding-top:20px; flex-shrink:0; }
        .sidebar h3 { text-align:center; margin-bottom:25px; font-weight:600; }
        .sidebar a { color:white; text-decoration:none; display:block; padding:12px 20px; margin:5px 15px; border-radius:10px; transition:all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background:#e37580ff; }
        .content-wrapper { flex-grow:1; display:flex; flex-direction:column; min-height:0; }
        .content { padding:25px; flex-grow:1; }
        .btn-primary { background-color:#ce8890ff; border:none; }
        .btn-primary:hover { background-color:#a46a71ff; }
        .card { border:none; border-radius:15px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
        footer { background-color:#a34b56ff; color:white; padding:15px 0; text-align:center; margin-top:auto; }
        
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
        .btn-outline-secondary {
            color: #a34b56;
            border-color: #e1939b;
        }
        .btn-outline-secondary:hover {
            background-color: #e1939b;
            border-color: #e1939b;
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
    <div class="dashboard-wrapper">
        <div class="sidebar">
            <h3><i class="fa-solid fa-store"></i> Seller Panel</h3>
            <a href="{{ route('business.dashboard') }}" class="{{ request()->routeIs('business.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Overview
            </a>
            <a href="{{ route('business.products.create') }}" class="{{ request()->routeIs('business.products.create') ? 'active' : '' }}">
                <i class="fa-solid fa-plus"></i> Add Product
            </a>
            <a href="{{ route('business.products.index') }}" class="{{ request()->routeIs('business.products.index') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i> My Products
            </a>
            <a href="{{ route('business.orders.index') }}" class="{{ request()->routeIs('business.orders.index') ? 'active' : '' }}">
                <i class="fa-solid fa-list"></i> My Orders
            </a>
            <a href="{{ route('business.reports.index') }}" class="{{ request()->routeIs('business.reports.index') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-bar"></i> Reports
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-link text-white text-decoration-none" style="width:100%; text-align:left; padding:12px 20px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>

        <div class="content-wrapper">
            <div class="content">
                @yield('content')
            </div>
            
            <footer>
                <p class="mb-0">2025 Pinky Website. All rights reserved.</p>
            </footer>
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


