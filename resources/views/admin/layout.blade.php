@extends('layouts.app')

@section('content')
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">Mynah Boutique Admin</a>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa fa-home"></i> Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fa fa-tags"></i> Categories
            </a>
            <a href="{{ route('admin.categories.create') }}">
                <i class="fa fa-plus-circle"></i> Add Category
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fa fa-box"></i> Products
            </a>
            <a href="{{ route('admin.products.create') }}">
                <i class="fa fa-plus-square"></i> Add Product
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fa fa-receipt"></i> Orders
            </a>
            <a href="{{ route('admin.carts.index') }}" class="{{ request()->routeIs('admin.carts.*') ? 'active' : '' }}">
                <i class="fa fa-shopping-cart"></i> Active Carts
            </a>
            <a href="{{ route('shop') }}">
                <i class="fa fa-store"></i> View Shop
            </a>
        </nav>
    </aside>

    <section class="admin-main">
        <div class="admin-topbar">
            <div>
                <h4 class="mb-0">@yield('admin-title', 'Dashboard')</h4>
                <small class="text-muted">Manage categories, products, carts and orders</small>
            </div>
            <div class="admin-user">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm admin-logout-btn">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @yield('admin-content')
    </section>
</div>

<style>
    .admin-shell {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        background: #f4f7fb;
    }

    .admin-sidebar {
        background: #241f2f;
        color: #fff !important;
        padding: 24px 18px;
    }

    .admin-brand {
        display: block;
        color: #fff !important;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 28px;
    }

    .admin-brand:hover,
    .admin-nav a:hover {
        color: #fff;
        text-decoration: none;
    }

    .admin-nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #efe5dc !important;
        padding: 12px 14px;
        border-radius: 6px;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .admin-nav a.active,
    .admin-nav a:hover {
        background: #b86b4b;
        color: #fff !important;
    }

    .admin-main {
        padding: 28px;
        min-width: 0;
    }

    .admin-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff;
        border: 1px solid #cfd8e5;
        box-shadow: 0 8px 18px rgba(25, 39, 74, 0.06);
        padding: 18px 22px;
        margin-bottom: 24px;
    }

    .admin-user {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #1f2937;
        font-weight: 600;
    }

    .admin-logout-btn {
        color: #fff;
        background: #241f2f;
        border: 1px solid #241f2f;
        padding: 8px 16px;
        font-weight: 600;
    }

    .admin-logout-btn:hover {
        color: #fff;
        background: #b86b4b;
        border-color: #b86b4b;
    }

    .admin-stat,
    .admin-panel {
        background: #fff;
        border: 1px solid #e4e8f0;
        box-shadow: 0 8px 20px rgba(25, 39, 74, 0.05);
    }

    .admin-stat {
        padding: 22px;
        min-height: 140px;
    }

    .admin-stat .icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #edf6ff;
        color: #b86b4b;
        margin-bottom: 20px;
    }

    .admin-panel {
        padding: 22px;
    }

    .admin-main .table {
        background: #fff;
        border: 1px solid #b8c4d6;
        color: #263241;
        margin-bottom: 18px;
    }

    .admin-main .table th,
    .admin-main .table td {
        border: 1px solid #b8c4d6 !important;
        vertical-align: middle;
        padding: 16px 18px;
    }

    .admin-main .table thead th {
        background: #e8eef7;
        color: #1f2937;
        font-weight: 700;
        border-bottom: 2px solid #9eacc0 !important;
    }

    .admin-main .table tbody tr:hover {
        background: #f7faff;
    }

    .admin-main .btn {
        border-radius: 4px;
        font-weight: 600;
    }

    .admin-main .btn-primary {
        color: #fff;
        background: #b86b4b;
        border-color: #b86b4b;
    }

    .admin-main .btn-primary:hover {
        color: #fff;
        background: #7f3f2a;
        border-color: #7f3f2a;
    }

    .admin-main .btn-secondary,
    .admin-main .btn-outline-secondary {
        color: #241f2f !important;
        background: #eef3fb;
        border-color: #9eacc0;
    }

    .admin-main .btn-secondary:hover,
    .admin-main .btn-outline-secondary:hover {
        color: #fff;
        background: #241f2f;
        border-color: #241f2f;
    }

    .admin-main .btn-danger {
        color: #fff;
        background: #dc3545;
        border-color: #dc3545;
    }

    .admin-form-card {
        background: #fff;
        border: 1px solid #b8c4d6;
        box-shadow: 0 8px 20px rgba(25, 39, 74, 0.06);
    }

    .admin-form-header {
        padding: 20px 24px;
        border-bottom: 1px solid #cfd8e5;
        background: #e8eef7;
    }

    .admin-form-body {
        padding: 24px;
    }

    .admin-form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
        border-top: 1px solid #cfd8e5;
        background: #f7faff;
    }

    .admin-main label {
        color: #263241;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-main .form-control,
    .admin-main .custom-select {
        border: 1px solid #9eacc0;
        color: #263241;
        min-height: 46px;
    }

    .admin-main textarea.form-control {
        min-height: 130px;
    }

    .admin-main .form-control:focus,
    .admin-main .custom-select:focus {
        border-color: #b86b4b;
        box-shadow: 0 0 0 0.15rem rgba(184, 107, 75, 0.18);
    }

    .admin-upload-box {
        border: 2px dashed #9eacc0;
        background: #f7faff;
        padding: 18px;
    }

    .admin-upload-box input {
        width: 100%;
    }

    .admin-preview-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 1px solid #9eacc0;
        background: #fff;
        padding: 4px;
    }

    @media (max-width: 991.98px) {
        .admin-shell {
            grid-template-columns: 1fr;
        }

        .admin-sidebar {
            position: static;
        }

        .admin-topbar {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }
    }
</style>
@endsection
