@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    @include('partials.header')

    <div class="container-fluid bg-secondary mb-5 page-hero cart-hero">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Shopping Cart</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ route('home') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Shopping Cart</p>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                @if($items->isEmpty())
                    <div class="text-center py-5 border">
                        <h5>Your cart is empty.</h5>
                        <a href="{{ route('shop') }}" class="btn btn-primary mt-3">Continue Shopping</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.update') }}">
                        @csrf
                        @method('PATCH')
                        <table class="table table-bordered text-center mb-0">
                            <thead class="bg-secondary text-dark">
                                <tr>
                                    <th>Products</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody class="align-middle">
                                @foreach($items as $item)
                                    <tr>
                                        <td class="align-middle text-left">
                                            <img src="{{ asset('img/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width: 50px;">
                                            {{ $item->product->name }}
                                        </td>
                                        <td class="align-middle">₹{{ number_format($item->product->price, 2) }}</td>
                                        <td class="align-middle">
                                            <input type="number" min="0" name="quantities[{{ $item->id }}]" class="form-control form-control-sm bg-secondary text-center mx-auto" style="width: 90px;" value="{{ $item->quantity }}">
                                        </td>
                                        <td class="align-middle">₹{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                                        <td class="align-middle">
                                            <button form="remove-cart-{{ $item->id }}" class="btn btn-sm btn-primary"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button class="btn btn-primary mt-3">Update Cart</button>
                    </form>

                    @foreach($items as $item)
                        <form id="remove-cart-{{ $item->id }}" method="POST" action="{{ route('cart.remove', $item->id) }}" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                @endif
            </div>
            <div class="col-lg-4">
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
                    </div>
                    <div class="card-body">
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
                        <a href="{{ route('checkout') }}" class="btn btn-block btn-primary my-3 py-3 {{ $items->isEmpty() ? 'disabled' : '' }}">Proceed To Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')
@endsection
