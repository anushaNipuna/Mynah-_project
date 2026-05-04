@extends('admin.layout')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Orders</h3>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $orders->firstItem() + $loop->index }}</td>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user_id ? '#' . $order->user_id : '-' }}</td>
                        <td>{{ $order->first_name }} {{ $order->last_name }}<br><small>{{ $order->email }}</small></td>
                        <td>₹{{ number_format($order->total_price, 2) }}</td>
                        <td><span class="badge badge-primary">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}
@endsection
