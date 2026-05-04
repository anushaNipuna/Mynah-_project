@extends('admin.layout')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Order #{{ $order->id }}</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6>Customer</h6>
                    <p class="mb-1"><strong>User ID:</strong> {{ $order->user_id ? '#' . $order->user_id : '-' }}</p>
                    <p class="mb-0">{{ $order->first_name }} {{ $order->last_name }}</p>
                    <small>{{ $order->email }} | {{ $order->phone }}</small>
                    <p class="mb-0 mt-2">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} {{ $order->zip }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Total</h6>
                    <p class="h5 mb-0">₹{{ number_format($order->total_price, 2) }}</p>
                    <small>Payment: {{ strtoupper($order->payment ?? 'N/A') }}</small>
                </div>
                <div class="col-md-4 mb-3">
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <label for="status">Status</label>
                        <div class="input-group">
                            <select name="status" id="status" class="form-control">
                                @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <button class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Order Item ID</th>
                    <th>Product ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Category ID</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>#{{ $item->id }}</td>
                        <td>{{ $item->product_id ? '#' . $item->product_id : '-' }}</td>
                        <td>{{ $item->product?->name }}</td>
                        <td>{{ $item->product?->category?->name }}</td>
                        <td>{{ $item->product?->category_id ? '#' . $item->product->category_id : '-' }}</td>
                        <td>₹{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
