@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid bg-secondary mb-5 page-hero dashboard-hero">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 260px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">My Dashboard</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ route('home') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Dashboard</p>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-4 mb-4">
                <div class="border p-4 h-100">
                    <h5 class="font-weight-semi-bold mb-3">Account</h5>
                    <p class="mb-1">{{ auth()->user()->name }}</p>
                    <p class="mb-0 text-muted">{{ auth()->user()->email }}</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary mt-4">Edit Profile</a>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="border p-4 h-100">
                    <h5 class="font-weight-semi-bold mb-3">Cart</h5>
                    <p class="mb-0">Items in cart: {{ auth()->user()->carts()->sum('quantity') }}</p>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary mt-4">View Cart</a>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="border p-4 h-100">
                    <h5 class="font-weight-semi-bold mb-3">Orders</h5>
                    <p class="mb-0">Total orders: {{ auth()->user()->orders()->count() }}</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary mt-4">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
@endsection
