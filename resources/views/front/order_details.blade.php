@extends('layouts.giftos')

@section('title', 'Order #' . $order->id . ' - Giftos')

@section('content')
    <section class="shop_section layout_padding">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <a href="{{ route('orders.index') }}" style="color: #f85a40;">
                        <i class="fa fa-arrow-left"></i> Back to My Orders
                    </a>
                </div>
            </div>

            <div class="heading_container heading_center">
                <h2>Order #{{ $order->id }}</h2>
            </div>

            <div class="row mt-4">
                {{-- Order Info --}}
                <div class="col-lg-4">
                    <div class="block" style="background: #f8f8f8; padding: 25px; border-radius: 10px;">
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                            ];
                        @endphp

                        <div class="text-center mb-3">
                            <span class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}"
                                style="padding: 10px 20px; font-size: 16px; border-radius: 20px;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <hr>

                        <p><strong>Order Date:</strong><br>
                            {{ $order->created_at->format('M d, Y') }}</p>

                        <p><strong>Customer Name:</strong><br>
                            {{ $order->customer_name }}</p>

                        <p><strong>Phone:</strong><br>
                            {{ $order->customer_phone }}</p>

                        <p><strong>Address:</strong><br>
                            {{ $order->customer_address }}</p>

                        <hr>

                        <hr>

                        <div class="mb-3">
                            <strong>Payment Method:</strong>
                            <p class="mb-1">
                                @if ($order->payment_method === 'stripe')
                                    <i class="fa fa-credit-card" style="color: #635bff;"></i> Credit Card
                                @else
                                    <i class="fa fa-money"></i> Cash on Delivery
                                @endif
                            </p>
                        </div>

                        <div class="mb-3">
                            <strong>Payment Status:</strong>
                            <p class="mb-1">
                                @php
                                    $paymentColors = [
                                        'pending' => 'warning',
                                        'paid' => 'success',
                                        'failed' => 'danger',
                                    ];
                                @endphp
                                <span class="badge badge-{{ $paymentColors[$order->payment_status] ?? 'secondary' }}"
                                    style="padding: 6px 12px; border-radius: 20px;">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>

                        <h5 class="text-center" style="color: #f85a40;">
                            Total: ${{ number_format($order->total_amount, 2) }}
                        </h5>
                    </div>
                </div>

                {{-- Order Items --}}
                <div class="col-lg-8">
                    <div class="block"
                        style="background: #fff; padding: 25px; border-radius: 10px; border: 1px solid #eee;">
                        <h4 style="margin-bottom: 20px;">Order Items</h4>

                        @foreach ($order->items as $item)
                            <div class="d-flex align-items-center mb-3 pb-3" style="border-bottom: 1px dashed #ddd;">
                                <div
                                    style="width: 80px; height: 80px; background: #f8f8f8; border-radius: 8px; margin-right: 15px; display: flex; align-items: center; justify-content: center;">
                                    @if ($item->product && $item->product->product_image)
                                        <img src="{{ asset('images/products/' . $item->product->product_image) }}"
                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    @else
                                        <i class="fa fa-image fa-2x text-muted"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        {{ $item->product->product_name ?? 'Deleted Product' }}
                                    </h6>
                                    <small class="text-muted">
                                        Quantity: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}
                                    </small>
                                </div>
                                <div>
                                    <strong style="color: #f85a40;">
                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                    </strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
