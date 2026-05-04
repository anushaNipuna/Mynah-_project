@extends('layouts.app')

@section('title', $product->name)

@section('content')
    @include('partials.header')

    <div class="container-fluid bg-secondary mb-5 page-hero detail-hero">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Shop Detail</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="{{ route('home') }}">Home</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0"><a href="{{ route('shop') }}">Shop</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">{{ $product->name }}</p>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 pb-5">
                <div class="border">
                    <img class="w-100" src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}">
                </div>
            </div>

            <div class="col-lg-7 pb-5">
                <h3 class="font-weight-semi-bold">{{ $product->name }}</h3>
                <p class="text-muted mb-2">{{ $product->category?->name }}</p>
                <h3 class="font-weight-semi-bold mb-4">₹{{ number_format($product->price, 2) }}</h3>
                <p class="mb-4">{{ $product->description }}</p>

                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex align-items-center mb-4 pt-2">
                    @csrf
                    <div class="input-group quantity mr-3" style="width: 120px;">
                        <input type="number" name="quantity" min="1" value="1" class="form-control bg-secondary text-center">
                    </div>
                    <button type="submit" class="btn btn-primary px-3">
                        <i class="fa fa-shopping-cart mr-1"></i> Add To Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <div class="container-fluid py-5">
            <div class="text-center mb-4">
                <h2 class="section-title px-5"><span class="px-2">You May Also Like</span></h2>
            </div>
            <div class="row px-xl-5">
                @foreach($relatedProducts as $related)
                    <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                        <div class="card product-item border-0 mb-4">
                            <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                <img class="img-fluid w-100" src="{{ asset('img/' . $related->image) }}" alt="{{ $related->name }}">
                            </div>
                            <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                <h6 class="text-truncate mb-3">{{ $related->name }}</h6>
                                <h6>₹{{ number_format($related->price, 2) }}</h6>
                            </div>
                            <div class="card-footer d-flex justify-content-between bg-light border">
                                <a href="{{ route('product.detail', $related) }}" class="btn btn-sm text-dark p-0">
                                    <i class="fas fa-eye text-primary mr-1"></i>View Detail
                                </a>
                                <form method="POST" action="{{ route('cart.add', $related) }}">
                                    @csrf
                                    <button class="btn btn-sm text-dark p-0"><i class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @include('partials.footer')
@endsection
