@extends('desktop.layout')
@section('title')
{{ config('app.name') }} - Latest Mobile Price And Full Specifications
@endsection
@section('meta')
<meta name="robots" content="index, follow">
<meta name="description" content="Get the best mobile prices in different countries at Gizbird. Compare prices from top brands like Apple, Samsung, and Huawei. Updated daily with new models and deals. Find your next phone now!">
@endsection
@section('head')
    <style>
.review-header-title-box{
            display: none;}
.scpecs-option{
            display: none;}
.r-review {
    overflow: hidden;
    position: relative;
    height: 314px;
    width: 310px;
    left: 1px;
}
.review-slide {
    display: flex;
}
.l-review {
    overflow: hidden;
    position: relative;
    height: 314px;
    width: 417px;
}
.top-content,.bottom-content {
    height: 157px;
    position: relative;
    overflow: hidden;
}
.top-content > a {
    display: block;
    height: 100%;
}

.top-content > a > h3,.bottom-content > a > h3 {
    position: absolute;
    bottom: 0px;
    left: 0px;
    width: 100%;
    z-index: 1;
    padding: 10px 10px;
    font: 400 20px/1.28 Google-Oswald,Arimo,Arial,sans-serif;
    color: #ffff;
    text-shadow: 1px 1px 2px rgb(0 0 0 / 80%);
    background: #0000005c;
}
.top-content > a > img,.bottom-content > a > img {
    position: absolute;
    width: 101%;
    top: 0;
    left: 0;
    z-index: 0;
}
.l-review > a > img {
    height: 100%;
    width: auto;
    position: relative;
}
.l-review > a > h3 {
    position: absolute;
    bottom: 0px;
    left: 0px;
    width: 100%;
    z-index: 1;
    padding: 10px 10px;
    font: 400 25px/1.28 Google-Oswald,Arimo,Arial,sans-serif;
    color: #fff;
    text-shadow: 1px 1px 2px rgb(0 0 0 / 80%);
    background: #0000005c;
}
.l-review > a {
    display: block;
    height: 100%;
}
    </style>
@endsection
@section('other-page-title')

    <div class="review-slide">
        @foreach ($articles->slice(0, 1) as $item)
        <div class="l-review">
            <a href="{{ url('article') }}/{{ $item->slug }}">
                <img src="{{ asset('uploads') }}/{{ $item->image }}" alt="{{ $item->title }}">
                <h3>{{ $item->title }}</h3>
            </a>
        </div>
        @endforeach
        <div class="r-review">
            @foreach ($articles->slice(1, 2) as $item)
            <div class="top-content">
                <a href="{{ url('article') }}/{{ $item->slug }}">
                    <img loading="lazy" src="{{ asset('uploads') }}/{{ $item->image }}" alt="{{ $item->title }}">
                    <h3>{{ $item->title }}</h3>
                </a>
            </div>
            @endforeach
            {{-- <div class="bottom-content">
                <a href="#">
                    <img src="" alt="">
                    <h3>Coming Soon</h3>
                </a>
            </div> --}}
        </div>
    </div>
@endsection
@section('aside')
<div class="more-device">
    <h4 class="sec-title">Upcoming Devices</h4>
    <ul style="background-color: #f2f2f2;display: grid;grid-template-columns: 33fr 33fr 33fr;align-items: center;">
        @foreach ($devices as $item)
        <li><a title="{{ $item->title }}" href="{{ url('/mobiles') }}/{{ $item->slug }}" class="phone-link"><img loading="lazy" src="{{ url('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">{{ $item->title }}</a>  
        @endforeach
       </li>
    </ul>
 </div>
@endsection
@section('content')
<div class="maker">  
    <ul class="fev-items">
        @foreach ($device_info as $item)
        <li><a title="{{ $item->title }}" href="{{ url('mobiles/'.$item->slug) }}"><img loading="lazy" src="{{ asset('uploads') }}/{{ $item->product_image }}"alt="{{ $item->title }}">
            <strong>{{ $item->title }}</strong></a></li>
            @endforeach
    </ul>
    {{ $device_info->links() }}
  </div>
@endsection