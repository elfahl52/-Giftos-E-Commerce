@extends('admin.layouts.app')

@section('title', 'All Orders')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">All Orders</h2>
        </div>
    </div>

    <section class="no-padding-top">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="block">
                        <div class="title"><strong>Manage Orders</strong></div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Products</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td>{{ $order->id }}</td>
                                            <td>
                                                <strong>{{ $order->customer_name }}</strong><br>
                                                <small>{{ $order->user->email ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $order->customer_phone }}</td>
                                            <td>
                                                @foreach($order->items as $item)
                                                    <small>
                                                        {{ $item->product->product_name ?? 'Deleted' }}
                                                        (x{{ $item->quantity }})<br>
                                                    </small>
                                                @endforeach
                                            </td>
                                            <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                            <td>
                                                <form action="{{ route('admin.update_order_status', $order->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <select name="status" class="form-control form-control-sm"
                                                            onchange="this.form.submit()" style="width: 130px;">
                                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                            Pending
                                                        </option>
                                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                            Processing
                                                        </option>
                                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                            Shipped
                                                        </option>
                                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                            Delivered
                                                        </option>
                                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                            Cancelled
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td>
                                                <small>{{ $order->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-info" data-toggle="modal"
                                                        data-target="#orderModal{{ $order->id }}">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- Modal for Order Details --}}
                                        <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Order #{{ $order->id }} Details</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                                                        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                                                        <p><strong>Address:</strong> {{ $order->customer_address }}</p>
                                                        <hr>
                                                        <h6>Items:</h6>
                                                        @foreach($order->items as $item)
                                                            <p>• {{ $item->product->product_name ?? 'Deleted' }} -
                                                               {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No orders yet</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
