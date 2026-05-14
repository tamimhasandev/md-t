@extends('desktop.layout')
@section('title')
    {{ config('app.name') ." - Brands"}}
@endsection

@section('deskbg')
<style type="text/css">
    .review-box::after {
    filter: none;
    background-repeat: no-repeat;
    background-size: cover;
    background-image: url({{ asset('images/mobile-bg.jpeg') }});

    }
 </style>
@endsection
@section('other-page-title')
    <h1 class="other-page-title">All Brands</h1>
@endsection
@section('content')
    <div class="brand-list">
        <ul>
            @foreach ($brands as $item)
            <li><a href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>  
            @endforeach
        </ul>
    </div>
@endsection