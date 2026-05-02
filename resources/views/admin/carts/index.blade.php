@extends('admin.layout')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Active Carts</h3>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Cart ID</th>
                    <th>User ID</th>
                    <th>User</th>
                    <th>Product ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Line Total</th>
                    <th>Updated</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $items->firstItem() + $loop->index }}</td>
                        <td>#{{ $item->id }}</td>
                        <td>{{ $item->user_id ? '#' . $item->user_id : '-' }}</td>
                        <td>{{ $item->user?->name }}<br><small>{{ $item->user?->email }}</small></td>
                        <td>{{ $item->product_id ? '#' . $item->product_id : '-' }}</td>
                        <td>{{ $item->product?->name }}</td>
                        <td>{{ $item->product?->category?->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format(($item->product?->price ?? 0) * $item->quantity, 2) }}</td>
                        <td>{{ $item->updated_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">No active cart items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
@endsection
