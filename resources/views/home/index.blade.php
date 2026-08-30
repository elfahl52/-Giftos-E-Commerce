@extends('layouts.giftos')

@section('title', 'Giftos - Home')
@section('show_slider') @endsection

@section('content')
    @include('home.homeSlider')
    @include('home.homeShop')
@endsection
