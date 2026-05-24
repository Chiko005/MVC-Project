@extends('layouts.app')

@section('title', $role === 'seller' ? 'Seller Onboarding - VeloMarket' : 'Create Account - VeloMarket')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-7">
        
        <!-- Registration Card -->
        <div class="card card-premium p-4">
            
            <div class="text-center mb-4">
                @if($role === 'seller')
                    <i class="fa-solid fa-shop text-secondary fs-2 mb-2 animate-float"></i>
                    <h3 class="fw-bold mb-1">Open Your Shop</h3>
                    <p class="text-muted small">Begin selling your products to thousands of shoppers today</p>
                @else
                    <i class="fa-solid fa-circle-user text-primary fs-2 mb-2 animate-float"></i>
                    <h3 class="fw-bold mb-1">Join as a Customer</h3>
                    <p class="text-muted small">Access active products, track orders, and write reviews</p>
                @endif
            </div>

            <!-- Role Quick Toggle Buttons -->
            <div class="d-flex justify-content-center gap-2 mb-4 bg-light p-2 rounded-4">
                <a href="{{ route('register.customer') }}" class="btn rounded-pill px-4 py-2 fw-semibold w-50 {{ $role === 'customer' ? 'btn-premium text-white' : 'btn-light border-0 shadow-none' }}">
                    <i class="fa-solid fa-user me-1"></i> Customer Account
                </a>
                <a href="{{ route('register.seller') }}" class="btn rounded-pill px-4 py-2 fw-semibold w-50 {{ $role === 'seller' ? 'btn-premium text-white' : 'btn-light border-0 shadow-none' }}">
                    <i class="fa-solid fa-shop me-1"></i> Seller Account
                </a>
            </div>

            <form action="{{ $role === 'seller' ? route('register.seller.handle') : route('register.customer.handle') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- General Details -->
                    <div class="{{ $role === 'seller' ? 'col-md-6 border-end' : 'col-md-12' }}">
                        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-id-card me-1 text-primary"></i> Personal Credentials</h5>
                        
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control form-control-premium @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="John Doe" required autofocus>
                            @error('name')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control form-control-premium @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="john@example.com" required>
                            @error('email')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number {{ $role === 'seller' ? '' : '(Optional)' }}</label>
                            <input type="text" name="phone" id="phone" class="form-control form-control-premium @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+1 (555) 0123" {{ $role === 'seller' ? 'required' : '' }}>
                            @error('phone')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" id="password" class="form-control form-control-premium @error('password') is-invalid @enderror" placeholder="At least 6 characters" required>
                            @error('password')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-premium" placeholder="Re-enter password" required>
                        </div>
                    </div>

                    <!-- Seller Shop Details -->
                    @if($role === 'seller')
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-store me-1 text-secondary"></i> Shop Profile Settings</h5>
                        
                        <!-- Shop Name -->
                        <div class="mb-3">
                            <label for="shop_name" class="form-label fw-semibold">Shop Name</label>
                            <input type="text" name="shop_name" id="shop_name" class="form-control form-control-premium @error('shop_name') is-invalid @enderror" value="{{ old('shop_name') }}" placeholder="Apex Gadget Hub" required>
                            @error('shop_name')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Shop Description -->
                        <div class="mb-3">
                            <label for="shop_description" class="form-label fw-semibold">Shop Description</label>
                            <textarea name="shop_description" id="shop_description" rows="5" class="form-control form-control-premium @error('shop_description') is-invalid @enderror" placeholder="Describe your store, key products, specialties, and business history..." required>{{ old('shop_description') }}</textarea>
                            @error('shop_description')
                                <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Onboarding Notice Alert -->
                        <div class="alert alert-warning border-0 rounded-4 p-3 small mb-0 d-flex gap-2">
                            <i class="fa-solid fa-circle-info text-warning fs-5"></i>
                            <div>
                                <strong>Onboarding Verification:</strong> Newly registered sellers require approval by an administrator before they can set up inventory or sell.
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-premium w-100 py-2.5 fs-6 shadow mt-4">
                    <i class="fa-solid fa-user-plus me-2"></i> Register &amp; Create Account
                </button>
            </form>

            <div class="text-center mt-3">
                <span class="text-muted small">Already have an account?</span>
                <a href="{{ route('login') }}" class="text-decoration-none small fw-bold text-primary ms-1">Log In here</a>
            </div>
        </div>

    </div>
</div>
@endsection
