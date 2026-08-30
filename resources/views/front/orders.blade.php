@extends('layouts.giftos')

@section('title', 'My Orders - Giftos')

@section('content')
    <section class="shop_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>My Orders</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif

            @if ($orders->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        @foreach ($orders as $order)
                            <div class="card mb-3" style="border-radius: 10px; border: 1px solid #eee;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="mb-1">Order #{{ $order->id }}</h5>
                                            <small class="text-muted">
                                                <i class="fa fa-calendar"></i>
                                                {{ $order->created_at->format('M d, Y - h:i A') }}
                                            </small>
                                        </div>
                                        <div>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'processing' => 'info',
                                                    'shipped' => 'primary',
                                                    'delivered' => 'success',
                                                    'cancelled' => 'danger',
                                                ];
                                            @endphp
                                            <span class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}"
                                                style="padding: 8px 15px; font-size: 14px; border-radius: 20px;">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="mt-2">
                                        <small>
                                            <strong>Payment:</strong>
                                            @php
                                                $paymentColors = [
                                                    'pending' => 'warning',
                                                    'paid' => 'success',
                                                    'failed' => 'danger',
                                                ];
                                            @endphp
                                            <span
                                                class="badge badge-{{ $paymentColors[$order->payment_status] ?? 'secondary' }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Products:</strong>
                                            <ul class="list-unstyled mt-2">
                                                @foreach ($order->items as $item)
                                                    <li class="mb-1">
                                                        • {{ $item->product->product_name ?? 'Deleted Product' }}
                                                        <span class="text-muted">(x{{ $item->quantity }})</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Shipping Address:</strong>
                                            <p class="mb-1 mt-2">{{ $order->customer_address }}</p>
                                            <p class="mb-1"><i class="fa fa-phone"></i> {{ $order->customer_phone }}</p>
                                            <p class="mb-0">
                                                <strong>Total: </strong>
                                                <span
                                                    style="color: #f85a40;">${{ number_format($order->total_amount, 2) }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa fa-shopping-bag" style="font-size: 80px; color: #ddd; margin-bottom: 20px;"></i>
                    <h4>You haven't placed any orders yet</h4>
                    <p class="text-muted">Start shopping to see your orders here.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">
                        <i class="fa fa-shopping-bag"></i> Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
