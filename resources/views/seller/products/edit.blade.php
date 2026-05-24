@extends('layouts.app')

@section('title', 'Edit Product: ' . $product->name . ' - VeloMarket')

@section('content')
<div class="mb-4">
    <a href="{{ route('seller.dashboard') }}" class="btn btn-light btn-sm border rounded-pill px-3 py-2 fw-semibold text-muted">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <!-- Edit Form Card -->
        <div class="card card-premium p-4 p-lg-5">
            <div class="mb-4 text-center">
                <i class="fa-solid fa-pen-to-square text-primary fs-1 mb-2 animate-float"></i>
                <h3 class="fw-bold mb-1">Edit Product Details</h3>
                <p class="text-muted small">Update pricing, replenish inventory stock, or change visual catalogs</p>
            </div>

            <form action="{{ route('seller.products.update', $product->id) }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Name -->
                    <div class="col-md-8 mb-3">
                        <label for="name" class="form-label fw-bold">Product Name</label>
                        <input type="text" name="name" id="name" class="form-control form-control-premium @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" placeholder="e.g. Smart Wireless Keyboard" required autofocus>
                        @error('name')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-4 mb-3">
                        <label for="category_id" class="form-label fw-bold">Product Category</label>
                        <select name="category_id" id="category_id" class="form-select form-control-premium @error('category_id') is-invalid @enderror" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label fw-bold">Price ($)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted rounded-start-3">$</span>
                            <input type="number" step="0.01" name="price" id="price" class="form-control form-control-premium @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" placeholder="29.99" min="0.01" required>
                        </div>
                        @error('price')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stock -->
                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label fw-bold">Inventory Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control form-control-premium @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" placeholder="e.g. 20" min="0" required>
                        @error('stock')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Product Status -->
                <div class="mb-3">
                    <label for="is_active" class="form-label fw-bold">Offer Visibility Status</label>
                    <select name="is_active" id="is_active" class="form-select form-control-premium @error('is_active') is-invalid @enderror" required>
                        <option value="1" {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>Active &bull; Display publicly on marketplace storefront</option>
                        <option value="0" {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>Draft / Inactive &bull; Hide from public searches and storefronts</option>
                    </select>
                    @error('is_active')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Optional Image Mockup Url -->
                <div class="mb-3">
                    <label for="image_url" class="form-label fw-bold">Optional Product Image URL</label>
                    <input type="url" name="image_url" id="image_url" class="form-control form-control-premium @error('image_url') is-invalid @enderror" value="{{ old('image_url', $product->image_path) }}" placeholder="e.g. https://images.unsplash.com/... (or leave blank to keep current)">
                    @error('image_url')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">Detailed Product Description</label>
                    <textarea name="description" id="description" rows="5" class="form-control form-control-premium @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-premium w-100 py-3 fs-5 shadow">
                    <i class="fa-solid fa-save me-2"></i> Save Changes &amp; Publish Updates
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
