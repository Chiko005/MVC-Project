@extends('layouts.app')

@section('title', 'Sign In - VeloMarket')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-5">
        
        <!-- Login Card -->
        <div class="card card-premium p-4">
            <div class="text-center mb-4">
                <i class="fa-solid fa-lock text-primary fs-2 mb-2 animate-float"></i>
                <h3 class="fw-bold mb-1">Welcome Back</h3>
                <p class="text-muted small">Sign in to manage your orders, products, or store</p>
            </div>
            
            <form action="{{ route('login.handle') }}" method="POST">
                @csrf
                
                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3 text-muted">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" class="form-control form-control-premium border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-3 text-muted">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <input type="password" name="password" id="password" class="form-control form-control-premium border-start-0" placeholder="••••••••" required>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted small fw-medium" for="remember">
                            Keep me signed in
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-premium w-100 py-2.5 fs-6 shadow mb-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Log In
                </button>
            </form>

            <div class="text-center mt-2">
                <span class="text-muted small">New to VeloMarket?</span>
                <div class="mt-2 d-flex justify-content-center gap-2">
                    <a href="{{ route('register.customer') }}" class="text-decoration-none small fw-bold text-primary">Customer Register</a>
                    <span class="text-muted small">|</span>
                    <a href="{{ route('register.seller') }}" class="text-decoration-none small fw-bold text-secondary">Seller Portal Onboarding</a>
                </div>
            </div>
        </div>

        <!-- Interactive Sandbox Demo accounts prefiller -->
        <div class="card card-premium mt-4 border-primary border-1 p-3">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-flask text-primary"></i>
                <h6 class="fw-bold mb-0 text-primary">Evaluation Sandbox - Auto Fill Accounts</h6>
            </div>
            <p class="text-muted small mb-3">Click any button below to instantly populate corresponding demo account credentials:</p>
            <div class="d-flex flex-column gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary text-start d-flex justify-content-between align-items-center rounded-3 p-2" onclick="prefill('admin@marketplace.com')">
                    <span><strong>1. Platform Admin</strong> <span class="badge bg-primary ms-2">Full Control</span></span>
                    <span class="small text-muted">admin@marketplace.com <i class="fa-solid fa-magic ms-1"></i></span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary text-start d-flex justify-content-between align-items-center rounded-3 p-2" onclick="prefill('seller1@marketplace.com')">
                    <span><strong>2. Active Seller</strong> <span class="badge bg-success ms-2">Approved Shop</span></span>
                    <span class="small text-muted">seller1@marketplace.com <i class="fa-solid fa-magic ms-1"></i></span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-warning text-start d-flex justify-content-between align-items-center rounded-3 p-2" onclick="prefill('seller2@marketplace.com')">
                    <span><strong>3. Pending Seller</strong> <span class="badge bg-warning ms-2">Pending Review</span></span>
                    <span class="small text-muted">seller2@marketplace.com <i class="fa-solid fa-magic ms-1"></i></span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-info text-start d-flex justify-content-between align-items-center rounded-3 p-2" onclick="prefill('customer1@marketplace.com')">
                    <span><strong>4. Shopper Customer</strong> <span class="badge bg-dark ms-2">Demo buyer</span></span>
                    <span class="small text-muted">customer1@marketplace.com <i class="fa-solid fa-magic ms-1"></i></span>
                </button>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function prefill(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
        
        // Dynamic visual flash effect to alert user of autofill
        const card = document.querySelector('.card-premium');
        card.style.transform = 'scale(1.02)';
        card.style.borderColor = '#4f46e5';
        setTimeout(() => {
            card.style.transform = 'none';
            card.style.borderColor = 'rgba(243, 244, 246, 0.9)';
        }, 300);
    }
</script>
@endsection
