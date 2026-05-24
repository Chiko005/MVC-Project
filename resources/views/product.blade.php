@extends('layouts.app')

@section('title', $product->name . ' - VeloMarket')

@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="btn btn-light btn-sm border rounded-pill px-3 py-2 fw-semibold text-muted">
        <i class="fa-solid fa-arrow-left-long me-1"></i> Back to Catalog
    </a>
</div>

<!-- Main Product Details Box -->
<div class="card card-premium p-4 p-lg-5 mb-5">
    <div class="row g-4 g-lg-5">
        
        <!-- Left Column: Product Image Showcase Mockup -->
        <div class="col-md-5">
            <div class="rounded-5 border d-flex flex-column align-items-center justify-content-center p-5 text-center shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #e0e7ff 0%, #e2e8f0 100%); min-height: 380px;">
                <span class="product-category-badge" style="top: 25px; left: 25px; font-size: 0.8rem; padding: 0.4rem 0.9rem;">
                    {{ $product->category->name }}
                </span>
                
                <i class="fa-solid {{ $product->category->slug === 'electronics' ? 'fa-laptop-code' : ($product->category->slug === 'fashion-apparel' ? 'fa-shirt' : ($product->category->slug === 'home-living' ? 'fa-couch' : 'fa-book-open-reader')) }} text-primary animate-float" style="font-size: 8.5rem; opacity: 0.75; margin-bottom: 2rem;"></i>
                
                <h6 class="text-muted fw-bold mb-0 text-uppercase tracking-wider" style="font-size: 0.7rem;">Product Mockup Asset</h6>
                <div class="position-absolute" style="width: 200px; height: 200px; background: rgba(79, 70, 229, 0.05); border-radius: 50%; bottom: -60px; right: -60px;"></div>
            </div>
        </div>

        <!-- Right Column: Product Metadata & Checkout controls -->
        <div class="col-md-7">
            
            <!-- Vendor / Seller Info -->
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-shop text-primary fs-5"></i>
                <span class="fw-semibold">Sold by: <span class="text-primary">{{ $product->seller->shop_name }}</span></span>
                <span class="badge bg-light text-success border border-success-subtle py-1 rounded-pill small"><i class="fa-solid fa-circle-check me-0.5"></i> Verified Seller</span>
            </div>

            <!-- Product Title -->
            <h1 class="display-6 fw-extrabold text-dark mb-2">{{ $product->name }}</h1>

            <!-- Ratings Summary -->
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="d-flex text-warning fs-5">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-star {{ $i <= $averageRating ? 'fa-solid' : 'fa-regular' }}"></i>
                    @endfor
                </div>
                <span class="fs-5 fw-extrabold text-dark">{{ $averageRating }}</span>
                <span class="text-muted fw-semibold">({{ count($product->reviews) }} reviews)</span>
            </div>

            <hr class="bg-light my-4">

            <!-- Price & Stock Status -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-6">
                    <span class="small text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Price</span>
                    <span class="display-5 fw-black text-primary font-monospace">${{ number_format($product->price, 2) }}</span>
                </div>
                <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                    @if($product->stock > 0)
                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-2 fw-bold">
                            <i class="fa-solid fa-circle-check me-1"></i> In Stock ({{ $product->stock }} left)
                        </span>
                        @if($product->stock < 5)
                            <div class="text-danger small fw-bold mt-1.5"><i class="fa-solid fa-circle-exclamation me-1"></i> Low Stock! Order soon.</div>
                        @endif
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-2 fw-bold">
                            <i class="fa-solid fa-circle-xmark me-1"></i> Out of Stock
                        </span>
                    @endif
                </div>
            </div>

            <!-- Product Description -->
            <div class="mb-4">
                <h6 class="fw-bold text-dark text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Product Overview</h6>
                <p class="text-muted mb-0" style="line-height: 1.6;">{{ $product->description }}</p>
            </div>

            <hr class="bg-light my-4">

            <!-- Checkout Controls Form -->
            @if($product->stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-4">
                        <label for="quantity" class="form-label small fw-bold">Select Quantity</label>
                        <div class="input-group">
                            <button type="button" class="btn btn-outline-secondary" onclick="stepQty(-1)"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" name="quantity" id="quantity" class="form-control form-control-premium text-center fw-bold font-monospace" value="1" min="1" max="{{ $product->stock }}" readonly>
                            <button type="button" class="btn btn-outline-secondary" onclick="stepQty(1)"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-premium w-100 py-2.5 fs-6 shadow d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i> Add item to Shopping Cart
                        </button>
                    </div>
                </form>
            @else
                <button class="btn btn-secondary w-100 py-2.5 fs-6 rounded-3 disabled shadow-none">
                    <i class="fa-solid fa-ban me-1"></i> Product Currently Unavailable
                </button>
            @endif

        </div>
    </div>
</div>

<!-- Reviews Section -->
<div class="row">
    
    <!-- Reviews Listing -->
    <div class="col-lg-7 mb-4">
        <div class="card card-premium p-4">
            <h4 class="fw-bold mb-4"><i class="fa-solid fa-comments me-1 text-primary"></i> Customer Feedback ({{ count($product->reviews) }})</h4>

            @if($product->reviews->isEmpty())
                <div class="text-center py-4">
                    <i class="fa-solid fa-comment-slash text-muted fs-2 mb-2"></i>
                    <p class="text-muted small mb-0">No reviews yet for this product. Be the first to share your purchase experience!</p>
                </div>
            @else
                <div class="d-flex flex-column gap-4">
                    @foreach($product->reviews as $rev)
                        <div class="border-bottom pb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary text-white font-bold rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($rev->customer->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">{{ $rev->customer->name }}</h6>
                                        <small class="text-muted">{{ $rev->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                                <div class="d-flex text-warning" style="font-size: 0.78rem;">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-star {{ $i <= $rev->rating ? 'fa-solid' : 'fa-regular' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-muted small mb-0 font-italic" style="line-height: 1.5;">
                                "{{ $rev->comment }}"
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Review Form (Only accessible for authenticated customers) -->
    <div class="col-lg-5 mb-4">
        <div class="card card-premium p-4 border-primary border-1 shadow-sm">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-pen-to-square me-1 text-primary"></i> Write a Product Review</h5>
            
            @guest
                <div class="text-center py-4 bg-light rounded-4">
                    <p class="text-muted small mb-3">Please log in to submit a rating and review feedback.</p>
                    <a href="{{ route('login') }}" class="btn btn-premium btn-sm rounded-pill px-4">Log In Now</a>
                </div>
            @elseif(auth()->user()->isCustomer())
                <form action="{{ route('customer.review.store', $product->id) }}" method="POST">
                    @csrf
                    
                    <!-- Rating Star Select -->
                    <div class="mb-3">
                        <label for="rating" class="form-label small fw-bold">Select Star Rating</label>
                        <select name="rating" id="rating" class="form-select form-control-premium @error('rating') is-invalid @enderror" required>
                            <option value="" disabled selected>Choose Stars...</option>
                            <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 Stars - Exceptional</option>
                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 Stars - Good quality</option>
                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 Stars - Average</option>
                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 Stars - Fair</option>
                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 Star - Unsatisfactory</option>
                        </select>
                        @error('rating')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Comment -->
                    <div class="mb-3">
                        <label for="comment" class="form-label small fw-bold">Review Comment</label>
                        <textarea name="comment" id="comment" rows="4" class="form-control form-control-premium @error('comment') is-invalid @enderror" placeholder="Write your review here... (minimum 5 characters)" required>{{ old('comment') }}</textarea>
                        @error('comment')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sandbox Reminder -->
                    <div class="alert alert-light border rounded-3 p-2 small mb-3 text-muted d-flex gap-1.5">
                        <i class="fa-solid fa-flask text-secondary"></i>
                        <div>
                            Only customers who bought this product can leave a review. For testing, checkout this item first!
                        </div>
                    </div>

                    <button type="submit" class="btn btn-premium w-100 py-2 fw-semibold">
                        Submit Review Feedback
                    </button>
                </form>
            @else
                <div class="alert alert-light border rounded-4 text-center py-4 mb-0">
                    <i class="fa-solid fa-lock text-muted fs-4 mb-2"></i>
                    <p class="text-muted small mb-0">Product reviews are restricted to **Customer** accounts only. Admin/Seller roles cannot write reviews.</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function stepQty(amount) {
        const qtyInput = document.getElementById('quantity');
        let currentVal = parseInt(qtyInput.value);
        let newVal = currentVal + amount;
        
        let min = parseInt(qtyInput.getAttribute('min'));
        let max = parseInt(qtyInput.getAttribute('max'));
        
        if (newVal >= min && newVal <= max) {
            qtyInput.value = newVal;
        }
    }
</script>
@endsection
