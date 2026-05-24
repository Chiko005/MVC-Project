@extends('layouts.app')

@section('title', 'My Orders - VeloMarket')

@section('content')
<div class="row">
    
    <!-- Sidebar Details summary -->
    <div class="col-lg-4 mb-4">
        <div class="card card-premium p-4 text-center">
            <div class="mb-3">
                <div class="bg-primary text-white font-bold rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto" style="width: 72px; height: 72px; font-size: 2rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
            <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
            <span class="badge bg-dark rounded-pill px-3 py-1.5 small mb-3">Customer Profile</span>
            <p class="text-muted small mb-0"><i class="fa-solid fa-envelope me-1"></i> {{ auth()->user()->email }}</p>
            @if(auth()->user()->phone)
                <p class="text-muted small mb-0"><i class="fa-solid fa-phone me-1"></i> {{ auth()->user()->phone }}</p>
            @endif
            
            <hr class="bg-light my-4">
            
            <div class="text-start">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-flask me-1 text-primary"></i> Sandbox Demonstration Roles</h6>
                <p class="text-muted small mb-3">You are logged in as a Buyer. To verify other modules, sign out and use the Demo Credentials on the Sign In page.</p>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-premium"><i class="fa-solid fa-shopping-basket me-1"></i> Continue Shopping</a>
                    <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-sign-out me-1"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active and past Orders list -->
    <div class="col-lg-8">
        <div class="card card-premium p-4 mb-4">
            <h3 class="fw-bold mb-4"><i class="fa-solid fa-bag-shopping text-primary me-1"></i> Your Order History</h3>
            
            @if($orders->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-bag-shopping text-muted fs-1 mb-3"></i>
                    <h4 class="fw-bold">No Orders Placed Yet</h4>
                    <p class="text-muted small mb-3">You have not completed any checkouts yet. Visit our marketplace to pick premium items!</p>
                    <a href="{{ route('home') }}" class="btn btn-premium rounded-pill px-4">Shop Products</a>
                </div>
            @else
                <div class="d-flex flex-column gap-4">
                    @foreach($orders as $order)
                        <div class="border rounded-4 p-3 bg-white shadow-sm">
                            <!-- Order Header details -->
                            <div class="row align-items-center g-3 border-bottom pb-3 mb-3">
                                <div class="col-sm-6">
                                    <h6 class="fw-bold text-primary mb-1">Order #{{ $order->id }}</h6>
                                    <small class="text-muted d-block">Placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}</small>
                                    <small class="text-muted font-monospace d-block">Tracking ID: <strong>{{ $order->tracking_number }}</strong></small>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <span class="badge badge-status badge-status-{{ $order->status }} me-1">{{ $order->status }}</span>
                                    <span class="fs-5 fw-extrabold text-dark font-monospace">${{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>

                            <!-- Shipment Tracking Timeline Widget -->
                            <div class="px-2 py-3 bg-light rounded-4 mb-4">
                                <h6 class="fw-bold mb-3 text-dark small px-2"><i class="fa-solid fa-location-dot text-primary me-1"></i> Delivery Progress Timeline</h6>
                                <div class="d-flex flex-wrap justify-content-between gap-2 px-3">
                                    <div class="small fw-semibold text-center d-flex flex-column align-items-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-success"></i>
                                        <span class="mt-1">Placed</span>
                                    </div>
                                    <div class="small fw-semibold text-center d-flex flex-column align-items-center">
                                        <i class="fa-solid {{ in_array($order->status, ['processing', 'completed']) ? 'fa-circle-check text-success' : 'fa-circle-dot text-muted' }} fs-5"></i>
                                        <span class="mt-1 text-muted">Processing</span>
                                    </div>
                                    <div class="small fw-semibold text-center d-flex flex-column align-items-center">
                                        <!-- Check if any item has been shipped/delivered -->
                                        @php
                                            $anyShipped = $order->items->contains(fn($item) => in_array($item->status, ['shipped', 'delivered']));
                                        @endphp
                                        <i class="fa-solid {{ $anyShipped || $order->status === 'completed' ? 'fa-circle-check text-success' : 'fa-circle-dot text-muted' }} fs-5"></i>
                                        <span class="mt-1 text-muted">Shipped</span>
                                    </div>
                                    <div class="small fw-semibold text-center d-flex flex-column align-items-center">
                                        <i class="fa-solid {{ $order->status === 'completed' ? 'fa-circle-check text-success' : 'fa-circle-dot text-muted' }} fs-5"></i>
                                        <span class="mt-1 text-muted">Delivered</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Address info -->
                            <div class="row mb-3 bg-white p-2.5 rounded-3 border">
                                <div class="col-md-6 border-end">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">Shipping Address</small>
                                    <span class="small fw-semibold text-dark">{{ $order->shipping_address }}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem;">Payment Method</small>
                                    <span class="small fw-semibold text-dark text-uppercase">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Credit Card' }}</span>
                                    <span class="badge bg-light text-muted border ms-2 small">{{ $order->payment_status === 'paid' ? 'Paid' : 'Pending Payment' }}</span>
                                </div>
                            </div>

                            <!-- Items List inside this Order (showing splits!) -->
                            <div class="table-responsive">
                                <table class="table table-sm table-borderless align-middle mb-0 small">
                                    <thead>
                                        <tr class="text-muted border-bottom" style="font-size: 0.72rem;">
                                            <th>Product Name</th>
                                            <th>Vendor</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-center">Fulfillment Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td class="fw-bold text-dark">{{ $item->product->name }}</td>
                                                <td><i class="fa-solid fa-shop text-muted me-1"></i> {{ $item->product->seller->shop_name }}</td>
                                                <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                                <td class="text-end font-monospace">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-status badge-status-{{ $item->status }}" style="font-size: 0.65rem;">{{ $item->status }}</span>
                                                </td>
                                                <td class="text-end">
                                                    @if($item->status === 'delivered')
                                                        <a href="{{ route('product.detail', $item->product->slug) }}#comment" class="btn btn-sm btn-outline-primary py-0.5 px-2 rounded-pill fw-semibold" style="font-size: 0.7rem;">
                                                            <i class="fa-solid fa-star me-0.5"></i> Review Item
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">Available upon delivery</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
