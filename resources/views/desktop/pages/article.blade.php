@extends('desktop.layout')
@foreach ($articles as $item)
@section('meta')
<meta name="description" content="{{ $item->title }}">
@endsection
@section('deskbg')
<style type="text/css">
    .review-box::after {
    filter: blur(10px);
    background-repeat: no-repeat;
    background-size: cover;
    background-image: url({{ asset('uploads') }}/{{ $item->image }});

    }
 </style>
@endsection
@section('other-page-title')
    <div class="title-dn">
        <h1 class="other-page-title">{{ $item->title }}</h1>
    </div>
@endsection
@section('head')
    <style>
     h1.other-page-title {
    z-index: 99999;
    top: 70%;
    position: relative;
    font: 400 35px/1.5 Google-Oswald,Arimo,Arial,sans-serif;
    color: #fff;
    -webkit-box-decoration-break: clone;
    -moz-box-decoration-break: clone;
    -ms-box-decoration-break: clone;
    box-decoration-break: clone;
    padding: 0 10px;
    display: inline;
    text-shadow: 1px 1px 2px rgb(0 0 0 / 80%);
}
.title-dn {
    position: absolute;
    bottom: 10px;
    width: 95%;
}
.article {
    font-family: 'Specs';
    padding: 10px;
}

.article > p {
    margin-top: 20px;
}

.article > p:first-child {
    margin-top: 0;
}

.article > h2,h3 {
    font-family: system-ui;
    font-size: 23px;
    font-weight: 500;
    margin: 20px 0;
}
img{
    width: 100%;
}
.releted-content-heading {
    border-bottom: none;
    padding: 13px 0px 5px;
    margin-bottom: 0;
    width: 100%;
    font: 600 15px 'Google-Oswald', sans-serif;
    color: #777;
    background: 0 0;
    text-transform: uppercase;
    font-family: 'Google-Oswald';
}

ul.releted-body {
    display: -ms-flexbox;
    display: flex;
    background-color: #f2f2f2;
    padding: 10px 11px;
    -ms-flex-wrap: nowrap;
    flex-wrap: nowrap;
    position: relative;
    -ms-flex-line-pack: stretch;
    align-content: stretch;
    -ms-flex-align: stretch;
    align-items: stretch;
}

li.releted-item {
    flex: 1;
    max-width: 25%;
    margin: 0 11px 0 0;
    font-size: 12px;
    font-weight: 500;
    width: auto;
    background: #fff;
    border: 1px solid #ddd;
    transition: all .1s ease-in-out;
    overflow: hidden;
}

li.releted-item > a {
    display: inline-block;
    line-height: 0;
}

li.releted-item > a >span {
    font-size: 13px;
    line-height: 1.3;
    padding: 11px 6px 6px;
    display: inline-block;
}
@keyframes movedown{0%,60%,75%,90%,to{animation-timing-function:cubic-bezier(0.215,0.61,0.355,1)}0%{-ms-transform:translateZ(0);transform:translateZ(0)}50%{transform:translate3d(0,-2px,0)}to{transform:none;-moz-transform:none;-ms-transform:none;-o-transform:none}}
li.releted-item:hover {
    border: 1px solid #d7d7d7;
    animation-name: movedown;
    animation-duration: .35s;
    animation-fill-mode: both;
}
p.meta {
    font-size: 13px;
    color: #7d7d7d;
    margin-top: 5px;
    margin-left: 10px;
}

p.meta > strong {
    font-weight: 600;
}
    </style>
@endsection
@section('content')
<p class="meta">By <strong>Team</strong> - <span>Published On: {{ $item->created_at->format('d M Y') }}</span></p>
    <div class="article">
        {!! $item->description !!}
    </div>
    <div class="article">
        <div class="releted-article">
            <div class="releted-content-heading">Related Articels</div>
            <ul class="releted-body">
                @foreach ($articlesRelated as $item)
                <li class="releted-item">
                    <a href="{{ url('/') }}/article/{{ $item->slug }}">
                        <img loading="lazy" src="{{ asset('/uploads') }}/{{ $item->image }}" alt="{{ $item->title }}">
                        <span>{{ $item->title }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "NewsArticle",
          "headline": "{{ $item->title }}",
          "image": [
            "{{ asset('/uploads').'/'.$item->image }}"
           ],
          "datePublished": "{{ $item->created_at }}",
          "dateModified": "{{ $item->updated_at }}",
          "author": [{
              "@type": "Person",
              "name": "Gizbird team",
              "url": "{{ url('/') }}"
            }]
        }
        </script>
@endsection
@section('title')
    {{ $item->title }} - {{ config('app.name') }}
@endsection
@endforeach
@section('aside')
<div class="more-device">
    <h4 class="sec-title">Latest Devices</h4>
    <ul style="background-color: #f2f2f2;display: grid;grid-template-columns: 33fr 33fr 33fr;align-items: center;">
        @foreach ($devices as $item)
        <li><a title="{{ $item->title }}" href="{{ url('/mobiles') }}/{{ $item->slug }}" class="phone-link"><img src="{{ url('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">{{ $item->title }}</a>  
        @endforeach
       </li>
    </ul>
 </div>
 <div class="more-device">
    <h4 class="sec-title">Upcoming Devices</h4>
    <ul style="background-color: #f2f2f2;display: grid;grid-template-columns: 33fr 33fr 33fr;align-items: center;">
        @foreach ($upcoming as $item)
        <li><a title="{{ $item->title }}" href="{{ url('/mobiles') }}/{{ $item->slug }}" class="phone-link"><img src="{{ url('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">{{ $item->title }}</a>  
        @endforeach
       </li>
    </ul>
 </div>
@endsection