@extends('layouts.giftos')

@section('title', 'Shop - Giftos')

<style>
    .product-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        position: relative;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(248, 90, 64, 0.25);
    }
    .product-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #f85a40, #ff9068);
        transform: scaleX(0);
        transition: transform 0.35s ease;
        z-index: 3;
    }
    .product-card:hover::before { transform: scaleX(1); }

    .product-badge {
        position: absolute;
        top: 12px; left: 12px;
        background: #f85a40;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        z-index: 2;
        transition: all 0.3s ease;
    }
    .product-card:hover .product-badge { background: #333; }

    .product-img {
        width: 100%;
        height: 220px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }
    .product-img img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-img img { transform: scale(1.1); }
    .no-image { font-size: 60px; color: #ddd; }

    .product-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(248, 90, 64, 0.88);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .product-card:hover .product-overlay { opacity: 1; }

    .overlay-btn {
        background: white;
        color: #f85a40;
        border: none;
        padding: 9px 20px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        width: 70%;
        text-align: center;
        transform: translateY(15px);
        transition: all 0.3s ease;
        display: inline-block;
    }
    .overlay-btn-cart { background: #333; color: white; }
    .product-card:hover .overlay-btn { transform: translateY(0); }
    .overlay-btn:hover {
        transform: scale(1.06) !important;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .product-info {
        padding: 15px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .product-name {
        font-size: 15px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        min-height: 40px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.3s ease;
    }
    .product-card:hover .product-name { color: #f85a40; }

    .product-stars { margin-bottom: 10px; font-size: 13px; }
    .product-stars .fa-star { color: #ffc107; }
    .product-stars .fa-star-o { color: #ddd; }
    .product-stars small { color: #999; margin-left: 4px; }

    .product-price {
        margin-top: auto;
        font-size: 18px;
        font-weight: 700;
        color: #f85a40;
        transition: transform 0.3s ease;
        transform-origin: left;
    }
    .product-card:hover .product-price { transform: scale(1.1); }
</style>

@section('content')
    <section class="shop_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>All Products</h2>
            </div>

            {{-- Filters --}}
            <div class="row mb-4 mt-4">
                <div class="col-12">
                    <form action="{{ route('products.index') }}" method="GET" class="row">
                        <div class="col-md-5 mb-2">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Search products...">
                        </div>
                        <div class="col-md-4 mb-2">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="row">
                @forelse($products as $product)
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                        <div class="product-card">
                            <span class="product-badge">New</span>

                            <div class="product-img">
                                @if ($product->product_image)
                                    <img src="{{ asset('images/products/' . $product->product_image) }}"
                                        alt="{{ $product->product_name }}">
                                @else
                                    <div class="no-image">
                                        <i class="fa fa-gift"></i>
                                    </div>
                                @endif

                                <div class="product-overlay">
                                    <a href="{{ route('products.show', $product->id) }}" class="overlay-btn">
                                        <i class="fa fa-eye"></i> View Product
                                    </a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="overlay-btn overlay-btn-cart">
                                            <i class="fa fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="product-info">
                                <a href="{{ route('products.show', $product->id) }}" style="text-decoration: none;">
                                    <h6 class="product-name">{{ $product->product_name }}</h6>
                                </a>

                                <div class="product-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= round($product->average_rating))
                                            <i class="fa fa-star"></i>
                                        @else
                                            <i class="fa fa-star-o"></i>
                                        @endif
                                    @endfor
                                    <small>({{ $product->reviews_count }})</small>
                                </div>

                                <div class="product-price">
                                    ${{ number_format($product->price, 0) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>No products found</h4>
                        <p class="text-muted">Try adjusting your search or filter.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary">Reset Filters</a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($products->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-center">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
