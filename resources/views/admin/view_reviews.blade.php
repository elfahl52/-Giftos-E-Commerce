@extends('admin.layouts.app')

@section('title', 'Manage Reviews')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Manage Reviews</h2>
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
                        <div class="title"><strong>All Reviews ({{ $reviews->count() }})</strong></div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Product</th>
                                        <th>Rating</th>
                                        <th>Comment</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reviews as $review)
                                        <tr>
                                            <td>{{ $review->id }}</td>
                                            <td><strong>{{ $review->user->name ?? 'Deleted' }}</strong></td>
                                            <td>{{ $review->product->product_name ?? 'Deleted' }}</td>
                                            <td>
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="fa fa-star" style="color: #ffc107;"></i>
                                                    @else
                                                        <i class="fa fa-star-o" style="color: #ddd;"></i>
                                                    @endif
                                                @endfor
                                            </td>
                                            <td>
                                                <small>{{ Str::limit($review->comment, 50) ?: '—' }}</small>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.toggle_review', $review->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="badge badge-{{ $review->approved ? 'success' : 'danger' }}"
                                                            style="border: none; cursor: pointer; padding: 6px 12px;"
                                                            title="Click to toggle">
                                                        {{ $review->approved ? 'Approved' : 'Hidden' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.delete_review', $review->id) }}"
                                                      method="POST" style="display: inline;"
                                                      onsubmit="return confirm('Delete this review?')">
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
                                            <td colspan="7" class="text-center">No reviews yet</td>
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
