@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Edit Category</h2>
        </div>
    </div>

    <section class="no-padding-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="block">
                        <div class="title"><strong>Edit: {{ $category->category_name }}</strong></div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="no-margin-bottom">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.update_category', $category->id) }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label>Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="category_name"
                                       value="{{ old('category_name', $category->category_name) }}"
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="category_description" rows="4"
                                          class="form-control">{{ old('category_description', $category->category_description) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update
                                </button>
                                <a href="{{ route('admin.view_category') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
