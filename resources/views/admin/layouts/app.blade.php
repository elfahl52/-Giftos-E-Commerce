<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Dark Bootstrap Admin')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('adminDash/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminDash/vendor/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminDash/css/font.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <link rel="stylesheet" href="{{ asset('adminDash/css/style.default.css') }}" id="theme-stylesheet">
    <link rel="stylesheet" href="{{ asset('adminDash/css/custom.css') }}">
    <link rel="shortcut icon" href="{{ asset('adminDash/img/favicon.ico') }}">

</head>
<body>
    <!-- Header -->
    @include('admin.partials.header')

    <div class="d-flex align-items-stretch">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Page Content Wrapper -->
        <div class="page-content">

            <!-- Dynamic Content Goes Here -->
            @yield('content')

            <!-- Footer -->
            @include('admin.partials.footer')
        </div>
    </div>

    <!-- JavaScript Files -->
    @include('admin.partials.scripts')

</body>
</html>
