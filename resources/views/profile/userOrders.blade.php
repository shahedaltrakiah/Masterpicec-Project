@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- My Orders Tab -->
    <div class="user-orders">
        <div class="table-responsive">
            <table class="table order-table text-center">
                <thead class="bg-primary-light">
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach(Auth::user()->orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->created_at }}</td>
                        <td>{{ $order->total_amount }} JD</td>
                        <td>{{ $order->delivery_address }}</td>
                        <td>
                            <span class="badge bg-{{ $order->order_status === 'completed' ? 'success' :
                                                      ($order->order_status === 'canceled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </td>
                        <td>
                            <!-- Cancel Button: Show only if order is pending and within 1 hour -->
                            @if($order->order_status === 'pending' && $order->created_at->diffInHours(now()) < 1)
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-outline-danger">
                                        Cancel Order
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
