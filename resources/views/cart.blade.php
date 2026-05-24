@extends('layouts.app')

@section('title', 'Shopping Cart - VeloMarket')

@section('content')
<h2 class="fw-bold mb-4"><i class="fa-solid fa-shopping-cart text-primary me-1"></i> Your Shopping Cart</h2>

@if(empty($cart))
    <!-- Empty Cart Notification -->
    <div class="card card-premium text-center p-5">
        <i class="fa-solid fa-cart-flatbed-suitcase text-muted fs-1 mb-3 animate-float"></i>
        <h4 class="fw-bold">Your cart is currently empty</h4>
        <p class="text-muted small mb-4">You have not added any products to your shopping cart yet. Browse our catalog to find exciting offers!</p>
        <div class="d-flex justify-content-center">
            <a href="{{ route('home') }}" class="btn btn-premium rounded-pill px-4">
                <i class="fa-solid fa-compass me-1"></i> Browse Products
            </a>
        </div>
    </div>
@else
    <div class="row">
        
        <!-- Cart Items List -->
        <div class="col-lg-8 mb-4">
            <div class="card card-premium p-4">
                <div class="d-flex flex-column gap-3">
                    @foreach($cart as $id => $item)
                        <div class="row align-items-center g-3 border-bottom pb-3 mb-2">
                            
                            <!-- Product Icon/Mockup -->
                            <div class="col-md-2 col-sm-3 text-center">
                                <div class="bg-light rounded-4 border d-flex align-items-center justify-content-center" style="width: 72px; height: 72px; margin: 0 auto; background: linear-gradient(135deg, #e0e7ff 0%, #e2e8f0 100%) !important;">
                                    <i class="fa-solid fa-laptop text-primary fs-3"></i>
                                </div>
                            </div>
                            
                            <!-- Product Details -->
                            <div class="col-md-5 col-sm-9">
                                <span class="product-seller-info mb-0.5 d-block">
                                    <i class="fa-solid fa-shop me-0.5 text-muted"></i> Seller: <strong>{{ $item['shop_name'] }}</strong>
                                </span>
                                <h6 class="fw-bold text-dark mb-1"><a href="{{ route('product.detail', $item['slug']) }}" class="text-decoration-none text-dark">{{ $item['name'] }}</a></h6>
                                <span class="fw-extrabold text-primary font-monospace">${{ number_format($item['price'], 2) }} each</span>
                            </div>

                            <!-- Quantity modifier forms -->
                            <div class="col-md-3 col-sm-6">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center gap-1.5 justify-content-center">
                                    @csrf
                                    <input type="number" name="quantity" class="form-control form-control-premium text-center fw-bold font-monospace py-1.5" value="{{ $item['quantity'] }}" min="1" max="99" style="width: 68px;">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary py-2 px-2.5 rounded-3" title="Update Quantity">
                                        <i class="fa-solid fa-sync"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Total & Delete -->
                            <div class="col-md-2 col-sm-6 text-end">
                                <span class="fs-5 fw-extrabold text-dark font-monospace mb-1 d-block">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle py-1.5 px-2" title="Remove Product">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none small fw-bold text-primary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card card-premium p-4">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Subtotal</span>
                    <span class="fw-bold text-dark font-monospace">${{ number_format($subtotal, 2) }}</span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Shipping Cost</span>
                    @if($shipping == 0)
                        <span class="badge bg-success-subtle text-success border border-success py-1.5 rounded-pill fw-bold">FREE SHIPPING</span>
                    @else
                        <span class="fw-bold text-dark font-monospace">${{ number_format($shipping, 2) }}</span>
                    @endif
                </div>

                @if($shipping > 0)
                    <div class="alert alert-light border rounded-4 p-2 small text-muted mb-4 d-flex gap-1.5 align-items-center">
                        <i class="fa-solid fa-circle-exclamation text-primary"></i>
                        <div>Add <strong>${{ number_format(150 - $subtotal, 2) }}</strong> more to unlock FREE shipping!</div>
                    </div>
                @endif

                <hr class="bg-light mb-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fs-5 fw-extrabold text-dark">Order Total</span>
                    <span class="fs-4 fw-black text-primary font-monospace">${{ number_format($total, 2) }}</span>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-premium w-100 py-2.5 fs-6 shadow">
                        <i class="fa-solid fa-sign-in me-1"></i> Log In to Checkout
                    </a>
                @elseif(auth()->user()->isCustomer())
                    <a href="{{ route('checkout') }}" class="btn btn-premium w-100 py-2.5 fs-6 shadow">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right-long ms-1"></i>
                    </a>
                @else
                    <div class="alert alert-light border rounded-4 text-center p-3 mb-0 small">
                        <i class="fa-solid fa-lock text-muted fs-4 mb-2 d-block"></i>
                        Checkout is restricted to **Customer** accounts only. Admin/Seller roles cannot place orders.
                    </div>
                @endguest
            </div>
        </div>

    </div>
@endif
@endsection
