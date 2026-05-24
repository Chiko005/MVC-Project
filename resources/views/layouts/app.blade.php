<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'VeloMarket - Multi-Vendor Marketplace')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Premium Stylesheet -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    
    <!-- Pre-render theme validation -->
    <script>
        (function () {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark-theme');
            }
        })();
    </script>
    
    @yield('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-premium sticky-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-premium d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="fa-solid fa-store text-primary animate-float"></i>
                <span>VeloMarket</span>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Large Etsy-Style Centered Search Bar -->
                <form action="{{ route('home') }}" method="GET" class="d-flex mx-lg-auto my-3 my-lg-0 w-50 etsy-search-group">
                    <input class="form-control etsy-search-input py-2" type="search" name="search" value="{{ request('search') }}" placeholder="Search for unique, handcrafted items..." aria-label="Search" required>
                    <button class="btn etsy-search-btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
                
                <!-- Right Nav Options -->
                <ul class="navbar-nav align-items-center gap-2">
                    <!-- Theme Toggle Button -->
                    <li class="nav-item me-lg-2">
                        <button id="themeToggle" class="btn btn-light rounded-pill border-0 shadow-none px-3 py-2 text-dark d-flex align-items-center justify-content-center" onclick="toggleTheme()" title="Switch Light/Dark Mode" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-moon text-dark" id="themeIcon"></i>
                        </button>
                    </li>
                    <!-- Cart Button (Always visible for all except admins/sellers) -->
                    @if(!auth()->check() || auth()->user()->isCustomer())
                    <li class="nav-item me-lg-2">
                        <a href="{{ route('cart.index') }}" class="btn btn-light position-relative border-0 shadow-sm rounded-pill px-3 py-2">
                            <i class="fa-solid fa-shopping-cart text-primary"></i>
                            @php
                                $cartCount = count(session()->get('cart', []));
                            @endphp
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                    @endif

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-light border-0 shadow-sm rounded-pill px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-sign-in me-1 text-primary"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register.customer') }}" class="btn btn-premium rounded-pill px-3 py-2">
                                Join Marketplace
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle bg-white shadow-sm rounded-pill px-3 py-2 fw-bold text-dark border d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-circle-user text-primary fs-5"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 mt-2">
                                @if(auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="fa-solid fa-gauge-high text-primary me-2"></i> Admin Panel
                                        </a>
                                    </li>
                                @elseif(auth()->user()->isSeller())
                                    @if(auth()->user()->is_approved)
                                        <li>
                                            <a class="dropdown-item rounded-3 py-2" href="{{ route('seller.dashboard') }}">
                                                <i class="fa-solid fa-shop text-primary me-2"></i> Seller Panel
                                            </a>
                                        </li>
                                    @else
                                        <li>
                                            <a class="dropdown-item rounded-3 py-2 text-warning" href="{{ route('seller.pending') }}">
                                                <i class="fa-solid fa-clock me-2"></i> Activation Pending
                                            </a>
                                        </li>
                                    @endif
                                @else
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('customer.dashboard') }}">
                                            <i class="fa-solid fa-bag-shopping text-primary me-2"></i> My Orders
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider bg-light"></li>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2 text-danger" href="{{ route('logout') }}">
                                        <i class="fa-solid fa-sign-out me-2"></i> Sign Out
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="flex-grow-1 py-4 container">
        <!-- Toast / Alerts Banner -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3" role="alert">
                <i class="fa-solid fa-circle-check fs-4 text-success"></i>
                <div class="fw-semibold">{{ session('success') }}</div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-4 text-danger"></i>
                <div class="fw-semibold">{{ session('error') }}</div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Customized Footer -->
    <footer class="bg-white border-top py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-1 fw-bold text-dark">&copy; {{ date('Y') }} VeloMarket. All rights reserved.</p>
            <p class="text-muted small mb-0">Developed with Laravel MVC &amp; Bootstrap 5. Centralized Multi-Vendor E-Commerce Platform.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Theme Toggle Functionality -->
    <script>
        function toggleTheme() {
            const doc = document.documentElement;
            const icon = document.getElementById('themeIcon');
            const toggleBtn = document.getElementById('themeToggle');
            
            if (doc.classList.contains('dark-theme')) {
                doc.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
                if (icon) {
                    icon.className = 'fa-solid fa-moon text-dark';
                }
                if (toggleBtn) {
                    toggleBtn.className = 'btn btn-light rounded-pill border-0 shadow-none px-3 py-2 text-dark d-flex align-items-center justify-content-center';
                }
            } else {
                doc.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
                if (icon) {
                    icon.className = 'fa-solid fa-sun text-white';
                }
                if (toggleBtn) {
                    toggleBtn.className = 'btn btn-dark rounded-pill border-0 shadow-none px-3 py-2 text-white d-flex align-items-center justify-content-center';
                }
            }
        }

        // Set correct icon and button styling on load
        document.addEventListener('DOMContentLoaded', () => {
            const icon = document.getElementById('themeIcon');
            const toggleBtn = document.getElementById('themeToggle');
            if (document.documentElement.classList.contains('dark-theme')) {
                if (icon) {
                    icon.className = 'fa-solid fa-sun text-white';
                }
                if (toggleBtn) {
                    toggleBtn.className = 'btn btn-dark rounded-pill border-0 shadow-none px-3 py-2 text-white d-flex align-items-center justify-content-center';
                }
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
