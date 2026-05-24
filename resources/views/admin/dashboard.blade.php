@extends('layouts.app')

@section('title', 'Admin Command Center - VeloMarket')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold mb-0"><i class="fa-solid fa-gauge-high text-primary me-1"></i> Admin Command Center</h2>
        <p class="text-muted mb-0">Monitor overall marketplace activity, moderate sellers, and maintain categories</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <span class="badge bg-dark rounded-pill py-2 px-3 fw-bold">
            <i class="fa-solid fa-shield-halved me-1 text-primary animate-float"></i> Platform Supervisor
        </span>
    </div>
</div>

<!-- Platform Stats Grid -->
<div class="row g-4 mb-5">
    <!-- Total Platform Sales -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-primary">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Platform Sales Volume</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">${{ number_format($totalSales, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Total Orders Placed -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-secondary">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Platform Total Orders</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">{{ $totalOrdersCount }} checkouts</span>
            </div>
        </div>
    </div>

    <!-- Verified Shops -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-success">
                <i class="fa-solid fa-shop"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Verified Shop Outlets</span>
                <span class="fs-4 fw-extrabold text-dark font-monospace">{{ $approvedSellersCount }} active</span>
            </div>
        </div>
    </div>

    <!-- Pending Seller Approvals -->
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon {{ $pendingSellersCount > 0 ? 'bg-warning-subtle text-warning' : 'stat-icon-warning' }}">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <span class="small text-muted d-block fw-semibold mb-0.5">Seller Applications</span>
                <span class="fs-4 fw-extrabold font-monospace {{ $pendingSellersCount > 0 ? 'text-warning fw-black animate-pulse' : 'text-dark' }}">
                    {{ $pendingSellersCount }} pending
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
    <!-- Left Column: Seller Onboarding Management -->
    <div class="col-lg-7 mb-4">
        
        <!-- Pending Seller Approvals -->
        <div class="card card-premium p-4 mb-4">
            <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clock-rotate-left me-1 text-warning"></i> Pending Vendor Registrations</h4>
            
            @if($pendingSellers->isEmpty())
                <div class="text-center py-4 bg-light rounded-4">
                    <i class="fa-solid fa-circle-check text-success fs-3 mb-2 animate-float"></i>
                    <p class="text-muted small mb-0 fw-semibold">All vendor onboarding applications cleared!</p>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($pendingSellers as $seller)
                        <div class="border rounded-4 p-3 bg-white shadow-sm">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-shop text-muted me-1"></i> Shop: {{ $seller->shop_name }}</h6>
                                    <small class="text-muted">Registered by: {{ $seller->name }}</small>
                                </div>
                                <span class="badge bg-warning rounded-pill px-2.5 py-1 text-uppercase small" style="font-size: 0.65rem;">Awaiting Review</span>
                            </div>

                            <p class="text-muted small mb-3 border-start ps-2 font-italic">
                                "{{ $seller->shop_description }}"
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fa-solid fa-phone me-1"></i> {{ $seller->phone }} &bull; <i class="fa-solid fa-envelope me-1"></i> {{ $seller->email }}
                                </small>
                                
                                <div class="d-flex gap-2">
                                    <form action="{{ route('admin.sellers.reject', $seller->id) }}" method="POST" onsubmit="return confirm('Reject this seller account registration?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1.5 rounded-pill fw-bold" style="font-size: 0.72rem;">Reject</button>
                                    </form>
                                    <form action="{{ route('admin.sellers.approve', $seller->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success text-white px-3 py-1.5 rounded-pill fw-bold" style="font-size: 0.72rem;">Approve &amp; Activate</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Verified Shops List -->
        <div class="card card-premium p-4">
            <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-store me-1 text-primary"></i> Active Verified Outlets</h4>
            
            @if($approvedSellers->isEmpty())
                <div class="text-center py-4 bg-light rounded-4">
                    <p class="text-muted small mb-0">No active shops registered on the platform yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead>
                            <tr class="text-muted border-bottom" style="font-size: 0.72rem;">
                                <th>Shop Name</th>
                                <th>Owner Name</th>
                                <th>Contact details</th>
                                <th>Registered Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approvedSellers as $shop)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $shop->shop_name }}</td>
                                    <td>{{ $shop->name }}</td>
                                    <td>
                                        <small class="text-muted d-block"><i class="fa-solid fa-envelope me-1"></i> {{ $shop->email }}</small>
                                        <small class="text-muted d-block"><i class="fa-solid fa-phone me-1"></i> {{ $shop->phone }}</small>
                                    </td>
                                    <td class="text-muted">{{ $shop->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Category Management & Order Audit log -->
    <div class="col-lg-5 mb-4">
        
        <!-- Category Manager CRUD -->
        <div class="card card-premium p-4 mb-4">
            <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-folder-tree me-1 text-primary"></i> Category Catalog</h4>

            <!-- Category lists table -->
            <div class="table-responsive mb-4">
                <table class="table table-sm align-middle mb-0 small">
                    <thead>
                        <tr class="text-muted border-bottom" style="font-size: 0.72rem;">
                            <th>Category Name</th>
                            <th class="text-center">Products</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td class="fw-bold text-dark">{{ $cat->name }}</td>
                                <td class="text-center"><span class="badge bg-light text-muted border font-monospace">{{ $cat->products_count }} items</span></td>
                                <td class="text-end">
                                    <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category? All products under it will be deleted.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 py-1 px-2"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Category inline creation form -->
            <form action="{{ route('admin.categories.store') }}" method="POST" class="p-3 bg-light rounded-4">
                @csrf
                <h6 class="fw-bold mb-3 text-dark small"><i class="fa-solid fa-circle-plus text-primary me-1"></i> List New Category</h6>
                
                <div class="mb-3">
                    <label for="cat_name" class="form-label small fw-bold">Name</label>
                    <input type="text" name="name" id="cat_name" class="form-control form-control-premium form-control-sm" placeholder="e.g. Sports &amp; Outdoors" required>
                </div>
                
                <div class="mb-3">
                    <label for="cat_desc" class="form-label small fw-bold">Description (Optional)</label>
                    <textarea name="description" id="cat_desc" rows="2" class="form-control form-control-premium form-control-sm" placeholder="Brief category description..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-sm btn-premium w-100 py-2 fw-bold">Create Category</button>
            </form>
        </div>

        <!-- Recent Platform transactions audit trail -->
        <div class="card card-premium p-4">
            <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-file-invoice-dollar me-1 text-primary"></i> Recent Transactions Log</h4>

            @if($recentOrders->isEmpty())
                <div class="text-center py-4 bg-light rounded-4">
                    <p class="text-muted small mb-0">No purchases recorded on the platform yet.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach($recentOrders as $order)
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border bg-white mb-1 shadow-xs small">
                            <div>
                                <span class="fw-bold text-dark d-block">Order #{{ $order->id }} &bull; ${{ number_format($order->total_amount, 2) }}</span>
                                <small class="text-muted">By: {{ $order->customer->name }} &bull; {{ $order->created_at->format('M d, Y') }}</small>
                            </div>
                            <span class="badge badge-status badge-status-{{ $order->status }}" style="font-size: 0.62rem;">{{ $order->status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
