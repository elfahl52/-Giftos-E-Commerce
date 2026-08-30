@extends('admin.layouts.app')

@section('title', 'Category')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Category</h2>
        </div>
    </div>

    <section class="no-padding-top">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="block">
                        <div class="title d-flex align-items-center justify-content-between">
                            <strong>All Categories</strong>
                            <a href="{{ route('admin.add_category') }}" class="btn btn-sm btn-primary">
                                <i class="fa fa-plus"></i> Add Category
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover no-margin-bottom">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td>{{ $category->category_name }}</td>
                                            <td>{{ $category->category_description ?? '—' }}</td>
                                            <td>
                                                <a href="{{ route('admin.edit_category', $category->id) }}"
                                                   class="btn btn-sm btn-info">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('admin.delete_category', $category->id) }}"
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                No categories found. <a href="{{ route('admin.add_category') }}">Add a new category</a>.
                                            </td>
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
