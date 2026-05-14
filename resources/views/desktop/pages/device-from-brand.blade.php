@extends('desktop.layout')

@section('title')
    {{ $brand_name }} - {{ config('app.name') }}
@endsection

@section('deskbg')
<style type="text/css">
    .review-box::after {
    filter: none;
    background-repeat: no-repeat;
    background-size: cover;
    background-image: url({{ asset('images/all-brands.jpeg') }});

    }
 </style>
@endsection

@section('other-page-title')
    <h1 class="other-page-title">{{ $brand_name }} Devices </h1>
@endsection
@section('meta')
<meta name="description" content="latest mobiles from  {{ $brand_name }} Official Unofficial Price and Full Specifications Rating Review.">
@endsection
@section('content')
    <div class="maker">  
        <ul class="fev-items">
            @foreach ($device_info as $item)
            <li><a title="{{ $item->title }}" href="{{ url('mobiles/'.$item->slug) }}"><img src="{{ asset('uploads') }}/{{ $item->product_image }}"alt="{{ $item->title }}">
                <strong>{{ $item->title }}</strong></a></li>
                @endforeach
        </ul>
        {{ $device_info->links() }}
      </div>
@endsection