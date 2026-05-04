@extends('admin.layout')

@section('admin-title', 'Admin Dashboard')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-stat">
                <span class="icon"><i class="fa fa-tags"></i></span>
                <p class="text-muted mb-2">Categories</p>
                <h2 class="mb-3">{{ $categoryCount }}</h2>
                <a href="{{ route('admin.categories.index') }}">Manage categories</a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-stat">
                <span class="icon"><i class="fa fa-box"></i></span>
                <p class="text-muted mb-2">Products</p>
                <h2 class="mb-3">{{ $productCount }}</h2>
                <a href="{{ route('admin.products.index') }}">Manage products</a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-stat">
                <span class="icon"><i class="fa fa-receipt"></i></span>
                <p class="text-muted mb-2">Orders</p>
                <h2 class="mb-3">{{ $orderCount }}</h2>
                <a href="{{ route('admin.orders.index') }}">View orders</a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="admin-stat">
                <span class="icon"><i class="fa fa-shopping-cart"></i></span>
                <p class="text-muted mb-2">Active Cart Items</p>
                <h2 class="mb-3">{{ $cartCount }}</h2>
                <a href="{{ route('admin.carts.index') }}">View carts</a>
            </div>
        </div>
    </div>

    <div class="admin-panel mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h5 class="mb-1">Quick Actions</h5>
                <p class="text-muted mb-0">Create and manage store data from here.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mr-2">Add Category</a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary mr-2">Add Product</a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary">Orders</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 mb-4">
            <div class="admin-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Orders</h5>
                    <a href="{{ route('admin.orders.index') }}">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                    <td>₹{{ number_format($order->total_price, 2) }}</td>
                                    <td><span class="badge badge-info">{{ ucfirst($order->status) }}</span></td>
                                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">View</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-4">
            <div class="admin-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Latest Products</h5>
                    <a href="{{ route('admin.products.index') }}">View All</a>
                </div>
                @forelse($latestProducts as $product)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <div class="text-muted small">{{ $product->category?->name }} | ₹{{ number_format($product->price, 2) }}</div>
                        </div>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    </div>
                @empty
                    <p class="text-muted mb-0">No products yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="admin-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Latest Categories</h5>
            <a href="{{ route('admin.categories.index') }}">View All</a>
        </div>
        <div class="row">
            @forelse($latestCategories as $category)
                <div class="col-md-4 mb-3">
                    <div class="border p-3 d-flex justify-content-between align-items-center">
                        <span>{{ $category->name }}</span>
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted mb-0">No categories yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
