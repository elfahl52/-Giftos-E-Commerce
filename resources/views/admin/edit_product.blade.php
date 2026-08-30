@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Edit Product</h2>
        </div>
    </div>

    <section class="no-padding-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="block">
                        <div class="title"><strong>Edit: {{ $product->product_name }}</strong></div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="no-margin-bottom">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.update_product', $product->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="product_name"
                                       value="{{ old('product_name', $product->product_name) }}"
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="product_description" rows="4"
                                          class="form-control">{{ old('product_description', $product->product_description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Price ($) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="price"
                                               value="{{ old('price', $product->price) }}"
                                               class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Quantity <span class="text-danger">*</span></label>
                                        <input type="number" name="quantity"
                                               value="{{ old('quantity', $product->quantity) }}"
                                               class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Product Image</label>
                                @if($product->product_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('images/products/' . $product->product_image) }}"
                                             alt="Current Image"
                                             style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                    </div>
                                @endif
                                <input type="file" name="product_image"
                                       class="form-control-file"
                                       accept="image/*">
                                <small class="form-text text-muted">
                                    Leave empty to keep current image
                                </small>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update Product
                                </button>
                                <a href="{{ route('admin.view_product') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
