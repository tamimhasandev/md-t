@extends('desktop.layout')

@section('title')
    {{ config('app.name') }} - {{ "search" }}
@endsection

@section('deskbg')
<style type="text/css">
    .review-box::after {
    filter: none;
    background-repeat: no-repeat;
    background-size: cover;
    background-image: url({{ asset('images/search-img.jpeg') }});

    }
 </style>
@endsection

@section('other-page-title')
    <h1 class="other-page-title">{{ "Search for : " }} {{ $search_Query }}</h1>
@endsection

@section('content')
    <div class="maker">  
        <ul class="fev-items">
            @foreach ($device_info as $item)
            <li><a href="{{ url('mobiles/'.$item->slug) }}"><img src="{{ asset('uploads') }}/{{ $item->product_image }}"alt="{{ $item->title }}">
                <strong>{{ $item->title }}</strong></a></li>
                @endforeach
        </ul>
      </div>
@endsection
