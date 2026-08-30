@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Welcome, {{ Auth::user()->name }}! 👋</h2>
        </div>
    </div>

    <section class="no-padding-top">
        <div class="container-fluid">

            {{-- ============ Stats Cards ============ --}}
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="block">
                        <div class="progress-details d-flex align-items-end justify-content-between">
                            <div class="title">
                                <div class="icon"><i class="icon-grid"></i></div>
                                <strong>Categories</strong>
                            </div>
                            <div class="number dashtext-1">{{ $stats['total_categories'] }}</div>
                        </div>
                        <a href="{{ route('admin.view_category') }}" class="small text-muted">View All →</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="block">
                        <div class="progress-details d-flex align-items-end justify-content-between">
                            <div class="title">
                                <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                                <strong>Products</strong>
                            </div>
                            <div class="number dashtext-2">{{ $stats['total_products'] }}</div>
                        </div>
                        <a href="{{ route('admin.view_product') }}" class="small text-muted">View All →</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="block">
                        <div class="progress-details d-flex align-items-end justify-content-between">
                            <div class="title">
                                <div class="icon"><i class="fa fa-shopping-bag"></i></div>
                                <strong>Total Orders</strong>
                            </div>
                            <div class="number dashtext-3">{{ $stats['total_orders'] }}</div>
                        </div>
                        <small class="text-warning">{{ $stats['pending_orders'] }} Pending</small>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="block">
                        <div class="progress-details d-flex align-items-end justify-content-between">
                            <div class="title">
                                <div class="icon"><i class="fa fa-dollar"></i></div>
                                <strong>Total Revenue</strong>
                            </div>
                            <div class="number dashtext-4">${{ number_format($stats['total_revenue'], 0) }}</div>
                        </div>
                        <small class="text-success">{{ $stats['delivered_orders'] }} Delivered</small>
                    </div>
                </div>
            </div>

            {{-- ============ Monthly Sales Chart + Orders by Status ============ --}}
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="block">
                        <div class="title"><strong><i class="fa fa-line-chart"></i> Sales (Last 6 Months)</strong></div>
                        <canvas id="salesChart" height="100"></canvas>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="block">
                        <div class="title"><strong><i class="fa fa-pie-chart"></i> Orders by Status</strong></div>
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- ============ Top Products + Recent Orders ============ --}}
            <div class="row">
                {{-- Top Selling Products --}}
                <div class="col-lg-6 mb-4">
                    <div class="block h-100">
                        <div class="title"><strong><i class="fa fa-trophy"></i> Top 5 Products</strong></div>

                        @if($topProducts->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Product</th>
                                            <th>Sold</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topProducts as $index => $product)
                                            <tr>
                                                <td>
                                                    <span class="badge badge-primary">{{ $index + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($product->product_image)
                                                            <img src="{{ asset('images/products/' . $product->product_image) }}"
                                                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                                                        @endif
                                                        {{ $product->product_name }}
                                                    </div>
                                                </td>
                                                <td><strong>{{ $product->total_sold }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center">No sales yet</p>
                        @endif
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="col-lg-6 mb-4">
                    <div class="block h-100">
                        <div class="title d-flex justify-content-between">
                            <strong><i class="fa fa-clock-o"></i> Recent Orders</strong>
                            <a href="{{ route('admin.view_orders') }}" class="small">View All →</a>
                        </div>

                        @if($recentOrders->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Customer</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $colors = [
                                                'pending' => 'warning',
                                                'processing' => 'info',
                                                'shipped' => 'primary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger',
                                            ];
                                        @endphp
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td>#{{ $order->id }}</td>
                                                <td>{{ $order->customer_name }}</td>
                                                <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                                                <td>
                                                    <span class="badge badge-{{ $colors[$order->status] }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center">No orders yet</p>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        // Monthly Sales Chart
        const salesData = @json($monthlySales);
        const salesLabels = salesData.map(d => d.month);
        const salesValues = salesData.map(d => parseFloat(d.total));

        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Revenue ($)',
                    data: salesValues,
                    borderColor: '#f85a40',
                    backgroundColor: 'rgba(248, 90, 64, 0.1)',
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Orders by Status Chart
        const ordersData = @json($ordersByStatus);
        const statusLabels = Object.keys(ordersData);
        const statusValues = Object.values(ordersData);
        const statusColors = statusLabels.map(s => {
            const colors = {
                'pending': '#ffc107',
                'processing': '#17a2b8',
                'shipped': '#007bff',
                'delivered': '#28a745',
                'cancelled': '#dc3545'
            };
            return colors[s] || '#6c757d';
        });

        new Chart(document.getElementById('ordersChart'), {
            type: 'doughnut',
            data: {
                labels: statusLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    data: statusValues,
                    backgroundColor: statusColors,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
@endsection
