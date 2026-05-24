@extends('layouts.app')

@section('title', 'Seller Panel - VeloMarket')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold mb-0"><i class="fa-solid fa-shop text-primary me-1"></i> Seller Control Center</h2>
        <p class="text-muted mb-0">Manage shop inventory, track earnings, and fulfill buyer shipments</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <span class="badge bg-light text-primary border border-primary-subtle py-2 px-3 rounded-pill fw-bold">
            <i class="fa-solid fa-store me-1"></i> Shop: {{ auth()->user()->shop_name }}
        </span>
    </div>
</div>

<!-- Dashboard Stats Widgets -->
<div class="row g-4 mb-5">
    <!-- Total Earnings -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-success">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Delivered Earnings</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">${{ number_format($deliveredSales, 2) }}</span>
            </div>
        </div>
    </div>
    
    <!-- Active Products -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-primary">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Listed Products</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">{{ $productsCount }} items</span>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alerts -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon {{ $lowStockCount > 0 ? 'bg-danger-subtle text-danger' : 'stat-icon-warning' }}">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Low Stock Warnings</span>
                <span class="fs-4 fw-extrabold font-monospace {{ $lowStockCount > 0 ? 'text-danger fw-black animate-pulse' : 'text-dark' }}">
                    {{ $lowStockCount }} alerts
                </span>
            </div>
        </div>
    </div>

    <!-- Incoming Orders -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-secondary">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Active Fulfillments</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">{{ $pendingOrdersCount }} pending</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
    <!-- Left Panel: Fulfill Incoming Orders -->
    <div class="col-lg-6 mb-4">
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-inbox me-1 text-primary"></i> Incoming Order Shipments</h4>
            
            @if($incomingItems->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-inbox text-muted fs-1 mb-3"></i>
                    <h5 class="fw-bold">No incoming orders yet</h5>
                    <p class="text-muted small mb-0">When customers purchase items from your store, their shipping details and quantities will display here.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($incomingItems as $item)
                        <div class="border rounded-4 p-3 bg-white shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-primary mb-0">Item Shipment #{{ $item->id }}</h6>
                                <span class="badge badge-status badge-status-{{ $item->status }}" style="font-size: 0.65rem;">{{ $item->status }}</span>
                            </div>
                            
                            <div class="small mb-3">
                                <p class="text-dark fw-bold mb-1"><i class="fa-solid fa-tag text-muted me-1"></i> Product: {{ $item->product->name }}</p>
                                <p class="text-muted mb-1"><i class="fa-solid fa-circle-info text-muted me-1"></i> Quantity: <strong>{{ $item->quantity }}</strong> &bull; Total Price: <strong>${{ number_format($item->price * $item->quantity, 2) }}</strong></p>
                                <p class="text-muted mb-1"><i class="fa-solid fa-user text-muted me-1"></i> Buyer: {{ $item->order->customer->name }}</p>
                                <p class="text-muted mb-0"><i class="fa-solid fa-map-pin text-muted me-1"></i> Destination: {{ $item->order->shipping_address }}</p>
                            </div>
                            
                            <!-- Fulfillment controller status updater -->
                            <form action="{{ route('seller.order-items.status', $item->id) }}" method="POST" class="row g-2 align-items-center">
                                @csrf
                                <div class="col-8">
                                    <select name="status" class="form-select form-control-premium form-select-sm" required>
                                        <option value="pending" {{ $item->status === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                        <option value="processing" {{ $item->status === 'processing' ? 'selected' : '' }}>Processing Order</option>
                                        <option value="shipped" {{ $item->status === 'shipped' ? 'selected' : '' }}>Shipped Package</option>
                                        <option value="delivered" {{ $item->status === 'delivered' ? 'selected' : '' }}>Delivered Successfully</option>
                                        <option value="cancelled" {{ $item->status === 'cancelled' ? 'selected' : '' }}>Cancel Shipment</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-sm btn-premium w-100 py-1.5 fw-bold" style="font-size: 0.72rem;">Update</button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Right Panel: Manage Products Inventory -->
    <div class="col-lg-6 mb-4">
        <div class="card card-premium p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-cubes me-1 text-primary"></i> Product Inventory</h4>
                <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-premium d-flex align-items-center gap-1.5 px-3">
                    <i class="fa-solid fa-plus"></i> List Product
                </a>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                    <h5 class="fw-bold">No Products Listed</h5>
                    <p class="text-muted small mb-0">List your catalog products today to begin showcasing them on our central marketplace storefront.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead>
                            <tr class="text-muted border-bottom" style="font-size: 0.72rem;">
                                <th>Product Name</th>
                                <th>Category</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Stock</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $prod)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $prod->name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $prod->category->name }}</span></td>
                                    <td class="text-end font-monospace">${{ number_format($prod->price, 2) }}</td>
                                    <td class="text-center">
                                        @if($prod->stock < 5)
                                            <span class="badge bg-danger-subtle text-danger border border-danger font-monospace fw-bold">{{ $prod->stock }} units</span>
                                        @else
                                            <span class="badge bg-light text-muted border font-monospace">{{ $prod->stock }} units</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1.5">
                                            <a href="{{ route('seller.products.edit', $prod->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 border-0" title="Edit Inventory"><i class="fa-solid fa-pen-to-square"></i></a>
                                            <form action="{{ route('seller.products.delete', $prod->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 border-0" title="Delete Product"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
