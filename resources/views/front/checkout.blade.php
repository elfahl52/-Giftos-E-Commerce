@extends('layouts.giftos')

@section('title', 'Checkout - Giftos')

@section('content')
    <section class="shop_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>Checkout</h2>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row mt-4">
                {{-- Shipping Info Form --}}
                <div class="col-lg-7">
                    <div class="block" style="background: #f8f8f8; padding: 30px; border-radius: 10px;">
                        <h4 style="margin-bottom: 25px;">
                            <i class="fa fa-truck"></i> Shipping Information
                        </h4>

                        <form action="{{ route('checkout.place') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name"
                                    value="{{ old('customer_name', auth()->user()->name) }}" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}"
                                    class="form-control" placeholder="e.g. 01xxxxxxxxx" required>
                            </div>

                            <div class="form-group">
                                <label>Delivery Address <span class="text-danger">*</span></label>
                                <textarea name="customer_address" rows="4" class="form-control" required>{{ old('customer_address') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Payment Method</label>
                                <div
                                    style="background: #e8f5e9; border: 1px solid #28a745; border-radius: 8px; padding: 12px 15px; color: #28a745; font-weight: 600;">
                                    💵 Cash on Delivery — Pay when you receive your order
                                </div>
                            </div>

                            <button type="submit" class="btn btn-block"
                                style="background: #f85a40; color: white; padding: 12px; border-radius: 30px; font-size: 16px; border: none;">
                                <i class="fa fa-check-circle"></i> Place Order
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-5">
                    <div class="block"
                        style="background: #fff; padding: 30px; border-radius: 10px; border: 1px solid #eee;">
                        <h4 style="margin-bottom: 25px;">
                            <i class="fa fa-shopping-cart"></i> Order Summary
                        </h4>

                        @php $total = 0; @endphp
                        @foreach ($cart as $id => $item)
                            @php
                                $itemTotal = $item['price'] * $item['quantity'];
                                $total += $itemTotal;
                            @endphp
                            <div class="d-flex justify-content-between mb-3 pb-3" style="border-bottom: 1px dashed #ddd;">
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item['quantity'] }} ×
                                        ${{ number_format($item['price'], 2) }}</small>
                                </div>
                                <strong>${{ number_format($itemTotal, 2) }}</strong>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <strong class="text-success">Free</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 style="color: #f85a40;">${{ number_format($total, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 
@endsection
