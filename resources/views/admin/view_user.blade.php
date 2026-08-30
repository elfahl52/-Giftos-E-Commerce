@extends('admin.layouts.app')

@section('title', 'Manage Users')

@section('content')
    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">Manage Users</h2>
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    ⚠️ {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="block">
                        <div class="title"><strong>All Users ({{ $users->count() }})</strong></div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('adminDash/img/avatar-6.jpg') }}"
                                                         style="width: 35px; height: 35px; border-radius: 50%; margin-right: 10px;">
                                                    <strong>{{ $user->name }}</strong>
                                                    @if($user->id === auth()->id())
                                                        <span class="badge badge-primary ml-2">You</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <form action="{{ route('admin.update_user_role', $user->id) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <select name="role" class="form-control form-control-sm"
                                                            style="width: 110px; display: inline-block;"
                                                            onchange="this.form.submit()"
                                                            {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>
                                                            User
                                                        </option>
                                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                                                            Admin
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td>
                                                <small>{{ $user->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td>
                                                @if($user->id !== auth()->id())
                                                    <form action="{{ route('admin.delete_user', $user->id) }}"
                                                          method="POST" style="display: inline;"
                                                          onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
