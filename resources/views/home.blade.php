@extends('layouts.app')

@section('title', 'VeloMarket - Centralized Multi-Vendor Marketplace')

@section('content')
<!-- Premium Hero Section -->
<div class="p-5 mb-5 rounded-5 premium-gradient-bg shadow-sm position-relative overflow-hidden">
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-lg-7">
            <h1 class="display-4 fw-extrabold text-white mb-3">Your Centralized Digital Marketplace</h1>
            <p class="lead text-white-50 mb-4 fw-medium">Discover premium electronics, trending fashion, cozy home decor, and educational books curated from verified marketplace sellers.</p>
            <div class="d-flex gap-3">
                <a href="#catalog" class="btn btn-light rounded-pill px-4 py-2.5 fw-bold text-primary shadow">
                    <i class="fa-solid fa-basket-shopping me-1"></i> Start Shopping
                </a>
                @guest
                <a href="{{ route('register.seller') }}" class="btn btn-outline-light rounded-pill px-4 py-2.5 fw-bold">
                    <i class="fa-solid fa-shop me-1"></i> Become a Vendor
                </a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
            <i class="fa-solid fa-store text-white animate-float" style="font-size: 11rem; opacity: 0.15;"></i>
        </div>
    </div>
    <!-- Subtle overlay glow decoration -->
    <div class="position-absolute" style="width: 250px; height: 250px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -80px; right: -80px;"></div>
</div>

<div class="row" id="catalog">
    
    <!-- Sidebar Filters -->
    <div class="col-lg-3 mb-4">
        <div class="card card-premium p-4 sticky-top" style="top: 90px; z-index: 5;">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-sliders me-1 text-primary"></i> Search &amp; Filter</h5>
            
            <form action="{{ route('home') }}" method="GET">
                <!-- Search Query -->
                <div class="mb-3">
                    <label for="search" class="form-label small fw-bold">Search Keywords</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" id="search" class="form-control form-control-premium" value="{{ request('search') }}" placeholder="What are you looking for?">
                        @if(request('search'))
                            <a href="{{ route('home', request()->except('search')) }}" class="btn btn-outline-secondary d-flex align-items-center"><i class="fa-solid fa-times"></i></a>
                        @endif
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="mb-3">
                    <label class="form-label small fw-bold">Categories</label>
                    <div class="d-flex flex-column gap-1.5">
                        <a href="{{ route('home', request()->except('category')) }}" class="text-decoration-none small d-flex justify-content-between align-items-center py-1 fw-semibold {{ !request('category') ? 'text-primary' : 'text-muted' }}">
                            <span>All Categories</span>
                            <i class="fa-solid fa-circle-chevron-right text-muted" style="font-size: 0.75rem;"></i>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('home', array_merge(request()->query(), ['category' => $cat->slug])) }}" class="text-decoration-none small d-flex justify-content-between align-items-center py-1 fw-semibold {{ request('category') === $cat->slug ? 'text-primary' : 'text-muted' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="badge bg-light text-muted border font-monospace">{{ $cat->products_count ?? $cat->products()->where('is_active', true)->count() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="mb-4">
                    <label class="form-label small fw-bold">Price Range ($)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control form-control-premium form-control-sm" value="{{ request('min_price') }}" placeholder="Min" min="0">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control form-control-premium form-control-sm" value="{{ request('max_price') }}" placeholder="Max" min="0">
                        </div>
                    </div>
                </div>

                <!-- Submit and Clear -->
                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-premium btn-sm w-100">
                        <i class="fa-solid fa-filter me-1"></i> Apply Filters
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'min_price', 'max_price']))
                        <a href="{{ route('home') }}" class="btn btn-light btn-sm w-100 border fw-bold text-dark">
                            Clear Filters
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Products Catalog Grid -->
    <div class="col-lg-9">
        
        <!-- Etsy Circular Category Navigation -->
        <div class="d-flex justify-content-center flex-wrap gap-4 mb-5 pt-3 w-100">
            <a href="{{ route('home', request()->except('category')) }}" class="circular-category-link">
                <div class="circular-category-image {{ !request('category') ? 'border-primary' : '' }}">
                    <i class="fa-solid fa-border-all"></i>
                </div>
                <div class="circular-category-text">All Items</div>
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', array_merge(request()->query(), ['category' => $cat->slug])) }}" class="circular-category-link">
                    <div class="circular-category-image {{ request('category') === $cat->slug ? 'border-primary' : '' }}">
                        <i class="fa-solid {{ $cat->slug === 'electronics' ? 'fa-laptop' : ($cat->slug === 'fashion-apparel' ? 'fa-shirt' : ($cat->slug === 'home-living' ? 'fa-couch' : 'fa-book-open')) }}"></i>
                    </div>
                    <div class="circular-category-text">{{ $cat->name }}</div>
                </a>
            @endforeach
        </div>

        @if($products->isEmpty())
            <div class="card card-premium text-center p-5">
                <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                <h4 class="fw-bold">No Products Found</h4>
                <p class="text-muted small mb-0">We couldn't find any products matching your search criteria. Try removing filters or searching for something else!</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($products as $prod)
                    <div class="col-md-4 col-sm-6">
                        <div class="card card-premium card-premium-hover product-card">
                            
                            <!-- Product Image Mockup -->
                            <div class="product-image-container">
                                <span class="product-category-badge">{{ $prod->category->name }}</span>
                                <i class="fa-solid {{ $prod->category->slug === 'electronics' ? 'fa-laptop' : ($prod->category->slug === 'fashion-apparel' ? 'fa-shirt' : ($prod->category->slug === 'home-living' ? 'fa-couch' : 'fa-book-open')) }} product-image-placeholder animate-float"></i>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                <!-- Vendor Title -->
                                <div class="product-seller-info mb-1">
                                    <i class="fa-solid fa-shop text-muted me-1"></i> Sold by: <strong>{{ $prod->seller->shop_name }}</strong>
                                </div>
                                
                                <h5 class="card-title fw-bold text-dark mb-2 text-truncate">{{ $prod->name }}</h5>
                                
                                <!-- Rating Stars -->
                                <div class="d-flex align-items-center gap-1.5 mb-3">
                                    @php $avgRating = $prod->averageRating(); @endphp
                                    <div class="d-flex text-warning" style="font-size: 0.82rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa-star {{ $i <= $avgRating ? 'fa-solid' : 'fa-regular' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="small text-muted fw-bold">({{ count($prod->reviews) }})</span>
                                </div>

                                <p class="text-muted small mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                    {{ $prod->description }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="lh-1">
                                        <span class="small text-muted d-block" style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase;">Price</span>
                                        <span class="fs-4 fw-extrabold text-primary font-monospace">${{ number_format($prod->price, 2) }}</span>
                                    </div>
                                    
                                    @if($prod->stock > 0)
                                        <form action="{{ route('cart.add', $prod->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-sm btn-premium d-flex align-items-center gap-1 px-3 py-2">
                                                <i class="fa-solid fa-cart-plus"></i> Add
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-danger rounded-pill px-3 py-2 small fw-bold">Sold Out</span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Bottom View Details Bar -->
                            <a href="{{ route('product.detail', $prod->slug) }}" class="btn btn-light btn-sm border-0 border-top rounded-top-0 rounded-bottom-4 py-2 fw-semibold text-muted text-center shadow-none w-100" style="font-size: 0.78rem;">
                                View Product Details <i class="fa-solid fa-arrow-right-long ms-1" style="font-size: 0.72rem;"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
