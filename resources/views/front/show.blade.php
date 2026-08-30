@extends('layouts.giftos')

@section('title', $product->product_name . ' - GIFTOS')

@section('content')
    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
                {{ session('success') }}
                <a href="{{ route('cart.index') }}" class="alert-link"><strong>View Cart →</strong></a>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    @endif

    {{-- Product Details --}}
    <section class="product_details_section layout_padding">
        <div class="container">
            {{-- Back button --}}
            <div class="row mb-4">
                <div class="col-12">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Shop
                    </a>
                </div>
            </div>

            {{-- Product Info --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="product_image_container"
                        style="background: #f8f8f8; padding: 20px; border-radius: 10px; text-align: center;">
                        @if ($product->product_image)
                            <img src="{{ asset('images/products/' . $product->product_image) }}"
                                alt="{{ $product->product_name }}"
                                style="max-width: 100%; max-height: 400px; object-fit: contain;">
                        @else
                            <img src="{{ asset('images/p1.png') }}" alt="{{ $product->product_name }}"
                                style="max-width: 100%; max-height: 400px;">
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="product_info" style="padding: 20px;">
                        <span class="badge"
                            style="background: #f85a40; color: white; padding: 8px 15px; border-radius: 20px; margin-bottom: 15px;">
                            {{ $product->category->category_name ?? 'Uncategorized' }}
                        </span>

                        <h2 style="margin-bottom: 20px;">{{ $product->product_name }}</h2>

                        <h3 style="color: #f85a40; margin-bottom: 20px;">
                            ${{ number_format($product->price, 2) }}
                        </h3>

                        <div style="margin-bottom: 20px;">
                            <span class="badge {{ $product->quantity > 0 ? 'badge-success' : 'badge-danger' }}"
                                style="padding: 8px 15px; font-size: 14px;">
                                @if ($product->quantity > 0)
                                    <i class="fa fa-check"></i> In Stock ({{ $product->quantity }} available)
                                @else
                                    <i class="fa fa-times"></i> Out of Stock
                                @endif
                            </span>
                        </div>

                        <hr>

                        <h5 style="margin-bottom: 15px;">Description</h5>
                        <p style="color: #666; line-height: 1.8;">
                            {{ $product->product_description ?? 'No description available for this product.' }}
                        </p>

                        <hr>

                        <div style="margin-top: 30px;">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit"
                                    class="btn btn-lg {{ $product->quantity > 0 ? 'btn-danger' : 'btn-secondary' }}"
                                    style="padding: 12px 40px; border-radius: 30px; font-size: 16px;"
                                    {{ $product->quantity == 0 ? 'disabled' : '' }}>
                                    <i class="fa fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ Reviews Section ============ --}}
    <section class="shop_section layout_padding" style="background: #f9f9f9;">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>Customer Reviews ({{ $product->reviews_count }})</h2>
            </div>

            {{-- Average Rating --}}
            <div class="text-center mb-4">
                <h1 style="color: #f85a40; font-weight: bold;">{{ number_format($product->average_rating, 1) }}</h1>
                <div>
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= round($product->average_rating))
                            <i class="fa fa-star" style="color: #ffc107; font-size: 26px;"></i>
                        @else
                            <i class="fa fa-star-o" style="color: #ffc107; font-size: 26px;"></i>
                        @endif
                    @endfor
                </div>
            </div>

            {{-- Messages --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row">
                {{-- Reviews List --}}
                <div class="col-lg-7">
                    @forelse($product->reviews as $review)
                        <div class="mb-4"
                            style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <div class="mt-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $review->rating)
                                                <i class="fa fa-star" style="color: #ffc107;"></i>
                                            @else
                                                <i class="fa fa-star-o" style="color: #ffc107;"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 mb-0 text-muted">{{ $review->comment }}</p>
                            @endif
                            @auth
                                @if (auth()->id() === $review->user_id)
                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="mt-2"
                                        onsubmit="return confirm('Delete your review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fa fa-star-o" style="font-size: 50px; color: #ddd;"></i>
                            <p class="text-muted mt-2">No reviews yet. Be the first to review this product!</p>
                        </div>
                    @endforelse
                </div>

                {{-- Add Review Form --}}
                <div class="col-lg-5">
                    @auth
                        @if (!$userReviewed)
                            <div
                                style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                <h5 class="mb-3"><i class="fa fa-pencil"></i> Write a Review</h5>
                                <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label>Your Rating <span class="text-danger">*</span></label>
                                        <div id="star-rating" style="font-size: 30px; cursor: pointer;">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa fa-star-o star" data-value="{{ $i }}"
                                                    style="color: #ffc107;"></i>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating-input" value="">
                                        @error('rating')
                                            <small class="text-danger d-block mt-1">Please select a rating</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Your Comment</label>
                                        <textarea name="comment" rows="3" class="form-control"
                                            placeholder="Share your experience with this product..."></textarea>
                                    </div>
                                    <button type="submit" class="btn"
                                        style="background: #f85a40; color: white; border-radius: 30px; padding: 8px 30px; border: none;">
                                        Submit Review
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fa fa-check-circle"></i> You have already reviewed this product ✅
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <a href="{{ route('login') }}" style="color: #f85a40;"><strong>Login</strong></a>
                            to write a review.
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Stars Script --}}
    @push('scripts')
        <script>
            document.querySelectorAll('#star-rating .star').forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.dataset.value);
                    document.getElementById('rating-input').value = value;
                    document.querySelectorAll('#star-rating .star').forEach((s, index) => {
                        if (index < value) {
                            s.classList.remove('fa-star-o');
                            s.classList.add('fa-star');
                        } else {
                            s.classList.remove('fa-star');
                            s.classList.add('fa-star-o');
                        }
                    });
                });
            });
        </script>
    @endpush

    {{-- Related Products --}}
    @if ($relatedProducts->count() > 0)
        <section class="shop_section layout_padding">
            <div class="container">
                <div class="heading_container heading_center">
                    <h2>Related Products</h2>
                </div>
                <div class="row mt-4">
                    @foreach ($relatedProducts as $related)
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="box">
                                <a href="{{ route('products.show', $related->id) }}">
                                    <div class="img-box">
                                        @if ($related->product_image)
                                            <img src="{{ asset('images/products/' . $related->product_image) }}"
                                                alt="{{ $related->product_name }}">
                                        @else
                                            <img src="{{ asset('images/p1.png') }}" alt="">
                                        @endif
                                    </div>
                                    <div class="detail-box">
                                        <h6>{{ $related->product_name }}</h6>
                                        <h6>
                                            Price
                                            <span>${{ number_format($related->price, 0) }}</span>
                                        </h6>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @push('styles')
        <style>
            .product_details_section {
                padding: 60px 0;
            }

            .product_image_container {
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            }

            .btn-danger {
                background-color: #f85a40 !important;
                border-color: #f85a40 !important;
            }

            .btn-danger:hover {
                background-color: #e04830 !important;
                border-color: #e04830 !important;
            }
        </style>
    @endpush
@endsection
