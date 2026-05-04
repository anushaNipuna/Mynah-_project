@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    @include('partials.header')

    <div class="container-fluid bg-secondary mb-5 page-hero checkout-hero">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Checkout</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ route('home') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Checkout</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('orders.place') }}">
        @csrf
        <div class="container-fluid pt-5">
            <div class="row px-xl-5">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <h4 class="font-weight-semi-bold mb-4">Billing Address</h4>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>First Name</label>
                                <input name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', auth()->user()->name) }}" type="text" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Last Name</label>
                                <input name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" type="text" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>E-mail</label>
                                <input name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" type="email" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Mobile No</label>
                                <input name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" type="text" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Address</label>
                                <input name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" type="text" required>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>City</label>
                                <input name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" type="text" required>
                                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>State</label>
                                <input name="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}" type="text" required>
                                @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label>ZIP Code</label>
                                <input name="zip" class="form-control @error('zip') is-invalid @enderror" value="{{ old('zip') }}" type="text" required>
                                @error('zip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-secondary mb-5">
                        <div class="card-header bg-secondary border-0">
                            <h4 class="font-weight-semi-bold m-0">Order Total</h4>
                        </div>
                        <div class="card-body">
                            <h5 class="font-weight-medium mb-3">Products</h5>
                            @forelse($items as $item)
                                <div class="d-flex justify-content-between">
                                    <p>{{ $item->product->name }} x {{ $item->quantity }}</p>
                                    <p>₹{{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                </div>
                            @empty
                                <p>Your cart is empty.</p>
                            @endforelse
                            <hr class="mt-0">
                            <div class="d-flex justify-content-between mb-3 pt-1">
                                <h6 class="font-weight-medium">Subtotal</h6>
                                <h6 class="font-weight-medium">₹{{ number_format($total, 2) }}</h6>
                            </div>
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-medium">Shipping</h6>
                                <h6 class="font-weight-medium">₹0.00</h6>
                            </div>
                        </div>
                        <div class="card-footer border-secondary bg-transparent">
                            <div class="d-flex justify-content-between mt-2">
                                <h5 class="font-weight-bold">Total</h5>
                                <h5 class="font-weight-bold">₹{{ number_format($total, 2) }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="card border-secondary mb-5">
                        <div class="card-header bg-secondary border-0">
                            <h4 class="font-weight-semi-bold m-0">Payment</h4>
                        </div>
                        <div class="card-body">
                            @foreach(['cod' => 'Cash On Delivery', 'upi' => 'UPI', 'card' => 'Card'] as $value => $label)
                                <div class="form-group">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" class="custom-control-input" name="payment" value="{{ $value }}" id="payment-{{ $value }}" {{ old('payment', 'cod') === $value ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="payment-{{ $value }}">{{ $label }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer border-secondary bg-transparent">
                            <button class="btn btn-lg btn-block btn-primary font-weight-bold my-3 py-3" {{ $items->isEmpty() ? 'disabled' : '' }}>Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @include('partials.footer')
@endsection
