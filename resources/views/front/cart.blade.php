@extends('layouts.giftos')

@section('title', 'Shopping Cart - Giftos')

@section('content')
    <section class="shop_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>Your Shopping Cart</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (count($cart) > 0)
                <div class="row mt-4">
                    <div class="col-lg-8">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach ($cart as $id => $item)
                                        @php
                                            $itemTotal = $item['price'] * $item['quantity'];
                                            $total += $itemTotal;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($item['image'])
                                                        <img src="{{ asset('images/products/' . $item['image']) }}"
                                                            alt="{{ $item['name'] }}"
                                                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                    @endif
                                                    <strong>{{ $item['name'] }}</strong>
                                                </div>
                                            </td>
                                            <td>${{ number_format($item['price'], 2) }}</td>
                                            <td>
                                                <form action="{{ route('cart.update') }}" method="POST"
                                                    class="d-flex align-items-center">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                        min="1" style="width: 70px;"
                                                        class="form-control form-control-sm">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary ml-2">
                                                        <i class="fa fa-refresh"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td><strong>${{ number_format($itemTotal, 2) }}</strong></td>
                                            <td>
                                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Cart Summary --}}
                    <div class="col-lg-4">
                        <div class="block" style="background: #f8f8f8; padding: 25px; border-radius: 10px;">
                            <h4 style="margin-bottom: 20px;">Cart Summary</h4>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <strong>${{ number_format($total, 2) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <strong>Free</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <h5>Total:</h5>
                                <h5 style="color: #f85a40;">${{ number_format($total, 2) }}</h5>
                            </div>
                            <a href="{{ route('checkout') }}" class="btn btn-block"
                                style="background: #f85a40; color: white; padding: 12px; border-radius: 30px; font-size: 16px;">
                                <i class="fa fa-credit-card"></i> Proceed to Checkout
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-block btn-outline-secondary mt-2">
                                <i class="fa fa-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <i class="fa fa-shopping-cart" style="font-size: 80px; color: #ddd; margin-bottom: 20px;"></i>
                        <h4>Your cart is empty</h4>
                        <p class="text-muted">Looks like you haven't added any products yet.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">
                            <i class="fa fa-shopping-bag"></i> Start Shopping
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
