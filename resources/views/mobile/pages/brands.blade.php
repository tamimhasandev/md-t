@extends('mobile.layout')
@section('content')
<h1 class="brand-title">All Brands</h1>
<div class="brand-list">
    <ul class="brand-wrapper">
        @foreach ($brands as $item)
        <li><a href="/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
        @endforeach

    </ul>
</div>
@endsection

@section('head')
<style>
    .brand-list {
    padding: 10px;
    overflow: hidden;
}

ul.brand-wrapper>li {
    width: 50%;
    float: left;
}

ul.brand-wrapper>li>a {
    display: block;
    text-transform: uppercase;
    text-decoration: none;
    font-size: 18px;
    color: #999;
    padding: 15px 10px;
    font-weight: 500;
}
</style>
@endsection

