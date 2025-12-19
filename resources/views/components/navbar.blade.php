@php
    use App\Services\CartService;
    use App\Models\User;
    $cartService = app(CartService::class);
    $cartCount = $cartService->getCount();
    $cartTotal = $cartService->getTotal();
    $user = null;
    if (session('user_id')) {
        $user = User::find(session('user_id'));
    }
@endphp

<style>
.pinky-navbar {
    background-color: #a34b56ff !important;
    padding: 0.5rem 0;
}
.pinky-navbar .navbar-brand, .pinky-navbar .nav-link, .pinky-navbar .navbar-toggler {
    color: #ffffff !important;
}
.pinky-navbar .nav-link {
    font-weight: 500;
    padding: 0.5rem 1rem !important;
    border-radius: 8px;
    transition: all 0.3s ease;
    margin: 0 4px;
}
.pinky-navbar .nav-link:hover, .pinky-navbar .nav-link.active {
    background-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-1px);
}
.pinky-navbar .logo {
    width: 50px;
    height: 50px;
    object-fit: contain;
}
.search-input {
    background: rgba(255, 255, 255, 0.1) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: white !important;
    width: 300px;
    min-width: 200px;
}
.search-input:focus {
    background: rgba(255, 255, 255, 0.15) !important;
    border-color: rgba(255, 255, 255, 0.5) !important;
    color: white !important;
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
}
.search-input::placeholder {
    color: rgba(255, 255, 255, 0.7) !important;
}
@media (max-width: 991px) {
    .search-input {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
.secondary-navbar {
    background-color: #e1939bff !important;
    padding: 0.3rem 0;
    font-size: 0.9rem;
}
.secondary-navbar .nav-link {
    color: #a34b56ff !important;
    font-weight: 500;
}
.scrolling-text-container {
    overflow: hidden;
    white-space: nowrap;
    width: 100%;
}
.scrolling-text {
    display: inline-block;
    animation: scroll-right-to-left 20s linear infinite;
    white-space: nowrap;
}
@keyframes scroll-right-to-left {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}
.scrolling-text:hover {
    animation-play-state: paused;
}
.btn-pink {
    background-color: #ce8890ff;
    color: white;
    border: none;
}
.btn-pink:hover {
    background-color: #a46a71ff;
    color: white;
}
.btn-beige {
    background-color: #f9cfd4ff;
    color: white;
    border: none;
}
.btn-beige:hover {
    background-color: #fbabb4ff;
    color: white;
}
.pinky-navbar .nav-link.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.pinky-navbar .nav-link.dropdown-toggle span {
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (max-width: 991px) {
    .pinky-navbar .nav-link.dropdown-toggle span {
        max-width: 100px;
    }
}
</style>

<nav class="navbar navbar-expand-lg navbar-light pinky-navbar">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('storage/images/logo.png') }}" alt="Pinky" class="logo me-3">
            <span class="fw-bold">PINKY</span>
        </a>
        
        <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                </li>
            </ul>
            
            <!-- Search Bar -->
            <form action="{{ route('products.index') }}" method="GET" class="d-flex me-3">
                <div class="input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control search-input" 
                        placeholder="Search products..." 
                        value="{{ request('search') }}"
                        aria-label="Search products"
                    >
                    <button class="btn btn-outline-light" type="submit" style="border-color: rgba(255, 255, 255, 0.3);">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <div class="d-flex align-items-center">
                <div class="nav-item me-3">
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #d9534f;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>
                
                <div class="nav-item me-3">
                    <span class="nav-link text-white">
                        <i class="fas fa-receipt me-1"></i>Rs. {{ number_format($cartTotal, 2) }}/-
                    </span>
                </div>
                
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        @if($user)
                            <span class="me-2">{{ $user->username }}</span>
                        @endif
                        <i class="fas fa-user-circle fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if(session('user_id'))
                            <li><h6 class="dropdown-header">{{ $user ? $user->username : 'User' }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.my-orders') }}"><i class="fas fa-shopping-bag me-2"></i>My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i>Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}"><i class="fas fa-user-plus me-2"></i>Register</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-light secondary-navbar">
    <div class="container-fluid">
        <div class="scrolling-text-container">
            <div class="scrolling-text">
                <span class="nav-link d-inline-block me-5"><i class="fas fa-star me-1"></i>Free Shipping on Orders Over Rs. 2000</span>
                <span class="nav-link d-inline-block me-5"><i class="fas fa-undo me-1"></i>30-Day Return Policy</span>
                <span class="nav-link d-inline-block me-5"><i class="fas fa-star me-1"></i>Free Shipping on Orders Over Rs. 2000</span>
                <span class="nav-link d-inline-block me-5"><i class="fas fa-undo me-1"></i>30-Day Return Policy</span>
            </div>
        </div>
        <div class="navbar-nav w-100 justify-content-between d-none">
            <div class="d-flex">
                <span class="nav-link"><i class="fas fa-star me-1"></i>Free Shipping on Orders Over Rs. 2000</span>
                <span class="nav-link"><i class="fas fa-undo me-1"></i>30-Day Return Policy</span>
            </div>
            <!-- <div class="d-flex">
                <span class="nav-link"><i class="fas fa-user me-1"></i>Welcome {{ session('user_id') ? 'User' : 'Guest' }}</span>
                @if(!session('user_id'))
                    <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                @endif
            </div> -->
        </div>
    </div>
</nav>


