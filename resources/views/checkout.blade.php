@extends('layouts.app')

@section('title', 'Secure Checkout - VeloMarket')

@section('content')
<h2 class="fw-bold mb-4"><i class="fa-solid fa-lock text-primary me-1"></i> Secure Checkout</h2>

<div class="row">
    
    <!-- Left Column: Shipping & Payment forms -->
    <div class="col-lg-7 mb-4">
        <div class="card card-premium p-4 p-lg-5">
            <h4 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-truck-fast me-1 text-primary"></i> 1. Shipping Details</h4>
            
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf
                
                <!-- Shipping Address -->
                <div class="mb-4">
                    <label for="shipping_address" class="form-label fw-bold">Full Shipping Address</label>
                    <textarea name="shipping_address" id="shipping_address" rows="3" class="form-control form-control-premium @error('shipping_address') is-invalid @enderror" placeholder="123 Main St, Suite 400, New York, NY 10001" required>{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <h4 class="fw-bold mb-4 text-dark pt-3"><i class="fa-solid fa-credit-card me-1 text-primary"></i> 2. Payment Method</h4>

                <!-- Payment Selectors -->
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="payment_method" id="pay_cod" value="cod" checked autocomplete="off" onclick="togglePaymentFields(false)">
                        <label class="btn btn-outline-secondary w-100 py-3 rounded-4 fw-bold d-flex flex-column align-items-center gap-2" for="pay_cod">
                            <i class="fa-solid fa-hand-holding-dollar fs-3"></i>
                            <span>Cash on Delivery</span>
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="payment_method" id="pay_card" value="card" autocomplete="off" onclick="togglePaymentFields(true)">
                        <label class="btn btn-outline-secondary w-100 py-3 rounded-4 fw-bold d-flex flex-column align-items-center gap-2" for="pay_card">
                            <i class="fa-solid fa-credit-card fs-3"></i>
                            <span>Credit Card</span>
                        </label>
                    </div>
                </div>

                <!-- Simulated Card Details (Toggled via JS) -->
                <div id="cardFields" class="p-4 bg-light rounded-4 mb-4" style="display: none;">
                    <h6 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-flask me-1"></i> Simulated Credit Card Processing</h6>
                    
                    <div class="mb-3">
                        <label for="card_name" class="form-label small fw-bold">Cardholder Name</label>
                        <input type="text" name="card_name" id="card_name" class="form-control form-control-premium" placeholder="John Doe">
                    </div>
                    
                    <div class="mb-3">
                        <label for="card_number" class="form-label small fw-bold">Card Number</label>
                        <input type="text" name="card_number" id="card_number" class="form-control form-control-premium" placeholder="1234567812345678">
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="card_expiry" class="form-label small fw-bold">Expiry Date</label>
                            <input type="text" id="card_expiry" class="form-control form-control-premium" placeholder="MM/YY">
                        </div>
                        <div class="col-6">
                            <label for="card_cvv" class="form-label small fw-bold">CVV Code</label>
                            <input type="text" id="card_cvv" class="form-control form-control-premium" placeholder="123">
                        </div>
                    </div>
                </div>

                <!-- Submit checkout -->
                <button type="submit" class="btn btn-premium w-100 py-3 fs-5 shadow mt-2">
                    <i class="fa-solid fa-circle-check me-2"></i> Place Order &amp; Pay
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Cart items review -->
    <div class="col-lg-5 mb-4">
        <div class="card card-premium p-4">
            <h5 class="fw-bold mb-4">Review Your Items</h5>
            
            <div class="d-flex flex-column gap-3 mb-4">
                @foreach($cart as $id => $item)
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $item['name'] }}</h6>
                            <small class="text-muted">Quantity: {{ $item['quantity'] }} &bull; Sold by: {{ $item['shop_name'] }}</small>
                        </div>
                        <span class="fw-bold text-dark font-monospace">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted fw-semibold">Subtotal</span>
                <span class="fw-bold text-dark font-monospace">${{ number_format($subtotal, 2) }}</span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted fw-semibold">Shipping Cost</span>
                @if($shipping == 0)
                    <span class="text-success fw-bold">FREE</span>
                @else
                    <span class="fw-bold text-dark font-monospace">${{ number_format($shipping, 2) }}</span>
                @endif
            </div>

            <hr class="bg-light mb-4">

            <div class="d-flex justify-content-between align-items-center">
                <span class="fs-5 fw-extrabold text-dark">Order Total</span>
                <span class="fs-4 fw-black text-primary font-monospace">${{ number_format($total, 2) }}</span>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function togglePaymentFields(show) {
        const cardFields = document.getElementById('cardFields');
        const cardName = document.getElementById('card_name');
        const cardNumber = document.getElementById('card_number');
        
        if (show) {
            cardFields.style.display = 'block';
            cardName.setAttribute('required', 'required');
            cardNumber.setAttribute('required', 'required');
        } else {
            cardFields.style.display = 'none';
            cardName.removeAttribute('required');
            cardNumber.removeAttribute('required');
        }
    }
</script>
@endsection
