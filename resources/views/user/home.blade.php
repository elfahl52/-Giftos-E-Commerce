@extends('admin.layouts.app')

@section('title', 'Dashboard - Welcome')

@section('content')
    {{-- Hero Section --}}
    <div class="page-header bg-gradient-primary text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; padding: 40px; margin-bottom: 30px;">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-3">Welcome back, {{ Auth::user()->name }}! 👋</h1>
                    <p class="mb-0 opacity-90">Here's what's happening with your account today.</p>
                </div>
                <div class="col-md-4 text-md-right text-center">
                    <div class="d-inline-block bg-white bg-opacity-20 rounded p-3">
                        <i class="fa fa-calendar fa-2x mb-2"></i>
                        <p class="mb-0 small">{{ now()->format('l, F j, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon"><i class="icon-user-1"></i></div>
                            <strong>Profile Completion</strong>
                        </div>
                        <div class="number dashtext-1">85%</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-1"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon"><i class="icon-grid"></i></div>
                            <strong>Total Products</strong>
                        </div>
                        <div class="number dashtext-2">{{ $totalProducts ?? 0 }}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-2"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon"><i class="icon-padnote"></i></div>
                            <strong>My Orders</strong>
                        </div>
                        <div class="number dashtext-3">{{ $myOrders ?? 0 }}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: {{ $myOrders ?? 0 }}%" aria-valuenow="{{ $myOrders ?? 0 }}" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-3"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <div class="statistic-block block">
                    <div class="progress-details d-flex align-items-end justify-content-between">
                        <div class="title">
                            <div class="icon"><i class="icon-writing-whiteboard"></i></div>
                            <strong>Categories</strong>
                        </div>
                        <div class="number dashtext-4">{{ $totalCategories ?? 0 }}</div>
                    </div>
                    <div class="progress progress-template">
                        <div role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" class="progress-bar progress-bar-template dashbg-4"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions Section --}}
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="block">
                    <div class="title d-flex align-items-center justify-content-between">
                        <strong>Quick Actions</strong>
                        <span class="badge badge-primary">Get Started</span>
                    </div>
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('profile.edit') }}" class="d-block text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 transition hover-lift" style="transition: all 0.3s;">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-primary mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-user text-white fa-2x"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Edit Profile</h6>
                                        <p class="card-text text-muted small mb-0">Update your personal information</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="#" class="d-block text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 transition hover-lift" style="transition: all 0.3s;">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-success mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-shopping-cart text-white fa-2x"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Browse Products</h6>
                                        <p class="card-text text-muted small mb-0">Explore our latest products</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="#" class="d-block text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 transition hover-lift" style="transition: all 0.3s;">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-info mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-list text-white fa-2x"></i>
                                        </div>
                                        <h6 class="card-title mb-2">My Orders</h6>
                                        <p class="card-text text-muted small mb-0">View your order history</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="#" class="d-block text-decoration-none">
                                <div class="card border-0 shadow-sm h-100 transition hover-lift" style="transition: all 0.3s;">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-warning mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-heart text-white fa-2x"></i>
                                        </div>
                                        <h6 class="card-title mb-2">Wishlist</h6>
                                        <p class="card-text text-muted small mb-0">Your saved items</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Featured Products Section --}}
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="block">
                    <div class="title d-flex align-items-center justify-content-between">
                        <strong><i class="fa fa-star text-warning mr-2"></i>Featured Products</strong>
                        <a href="#" class="btn btn-sm btn-primary">View All <i class="fa fa-arrow-right ml-1"></i></a>
                    </div>

                    @if(isset($featuredProducts) && $featuredProducts->count() > 0)
                        <div class="row">
                            @foreach($featuredProducts as $product)
                                <div class="col-md-4 col-sm-6 mb-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-img-top" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                            <i class="fa fa-image text-white fa-4x opacity-50"></i>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title mb-2">{{ $product->name }}</h6>
                                            <p class="card-text text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="text-primary mb-0">${{ number_format($product->price, 2) }}</h5>
                                                <a href="#" class="btn btn-sm btn-outline-primary">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-box-open fa-4x text-muted mb-3"></i>
                            <p class="text-muted mb-3">No featured products available yet.</p>
                            <p class="small text-muted">Products will appear here once they are added by administrators.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent Activity & Info Section --}}
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="block h-100">
                    <div class="title"><strong><i class="fa fa-clock-o mr-2"></i>Recent Activity</strong></div>

                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-badge bg-success">
                                <i class="fa fa-check"></i>
                            </div>
                            <div class="timeline-panel">
                                <h6>Account Created</h6>
                                <p class="small text-muted mb-0">Welcome! Your account has been successfully created.</p>
                                <small class="text-muted">{{ Auth::user()->created_at->diffForHumans() }}</small>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <div class="timeline-badge bg-info">
                                <i class="fa fa-user"></i>
                            </div>
                            <div class="timeline-panel">
                                <h6>Profile Updated</h6>
                                <p class="small text-muted mb-0">Your profile information has been updated.</p>
                                <small class="text-muted">2 hours ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="block h-100">
                    <div class="title"><strong><i class="fa fa-info-circle mr-2"></i>Quick Info</strong></div>

                    <div class="alert alert-info mb-3">
                        <h6 class="alert-heading mb-2"><i class="fa fa-lightbulb-o mr-2"></i>Getting Started</h6>
                        <p class="mb-2 small">Welcome to our platform! Here are some tips to get started:</p>
                        <ul class="small mb-0">
                            <li>Complete your profile to unlock all features</li>
                            <li>Browse our product catalog</li>
                            <li>Check out our latest offers</li>
                        </ul>
                    </div>

                    <div class="alert alert-success mb-0">
                        <h6 class="alert-heading mb-2"><i class="fa fa-shield mr-2"></i>Account Status</h6>
                        <p class="small mb-0">Your account is verified and in good standing. All features are available.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Custom CSS for hover effects --}}
    <style>
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        .icon-circle {
            transition: all 0.3s;
        }

        .hover-lift:hover .icon-circle {
            transform: scale(1.1);
        }

        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-item {
            position: relative;
            padding-left: 50px;
            margin-bottom: 20px;
        }

        .timeline-badge {
            position: absolute;
            left: 0;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .timeline-panel {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
@endsection
