@extends('layouts.app')

@section('title', 'Approval Pending - VeloMarket')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-6">
        
        <!-- Pending Card -->
        <div class="card card-premium text-center p-5 border-warning border-1">
            <div class="mb-4">
                <i class="fa-solid fa-hourglass-half text-warning fs-1 animate-float"></i>
            </div>
            
            <h3 class="fw-bold mb-3">Shop Activation Pending</h3>
            
            <p class="text-dark fw-semibold mb-2">
                Thank you for onboarding, <span class="text-primary">{{ auth()->user()->name }}</span>!
            </p>
            
            <div class="p-3 bg-light rounded-4 text-start mb-4">
                <p class="text-muted small mb-2">
                    <i class="fa-solid fa-store text-secondary me-1"></i> <strong>Shop Name:</strong> {{ auth()->user()->shop_name }}
                </p>
                <p class="text-muted small mb-0">
                    <i class="fa-solid fa-file-text text-secondary me-1"></i> <strong>Shop Description:</strong> {{ auth()->user()->shop_description }}
                </p>
            </div>
            
            <p class="text-muted mb-4 small">
                Your vendor profile has been submitted successfully to the marketplace administration. Our administrators are currently reviewing your store description and bank details. You will gain full access to product management and seller dashboard tools immediately upon approval.
            </p>
            
            <hr class="bg-light my-4">
            
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-light border shadow-sm rounded-pill px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-home me-1"></i> Go to Homepage
                </a>
                <a href="{{ route('logout') }}" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-sign-out-alt me-1"></i> Sign Out
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
