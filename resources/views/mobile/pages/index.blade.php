@extends('mobile.layout')
@section('title')
{{ config('app.name') }} - Latest Mobile Price And Full Specifications
@endsection
@section('meta')
<meta name="robots" content="index, follow">
<meta name="description" content="Get the best mobile prices in different countries at Gizbird. Compare prices from top brands like Apple, Samsung, and Huawei. Updated daily with new models and deals. Find your next phone now!">
<script type="application/ld+json">
{
"@type": "WebPage",
"name": "Gizbird | The source for tech buying advice",
"description": "The latest technology news and reviews, gadgets and more",
"url": "https://www.gizbird.com",
"@context": "http://schema.org"
}
</script>
<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "WebSite",
"name": "Gizbird",
"url": "https://www.gizbird.com",
"publisher": {
"@context": "https://schema.org",
"@type": "Organization",
"name": "Gizbird",
"url": "https://www.gizbird.com",
"logo": {
"@context": "https://schema.org",
"@type": "ImageObject",
"url": "https://www.gizbird.com/images/gizbird.webp",
"caption": "Gizbird logo"
}
},
"potentialAction": {
"@context": "https://schema.org",
"@type": "SearchAction",
"target": "https://www.gizbird.com/search?q={query}",
"query-input": "required name=query"
}
}
</script>
@endsection
@section('content')
<div class="article">
    <h2 class="title-h2">Featured Brands</h2>
    <div class="brand-featurd">
        <a href="{{ url('/brand/apple') }}">
            <div class="pop_brnd_img">
                <img loading="lazy" src="{{ asset('images/apple.jpeg') }}" alt="gizbird apple">
            </div>
        </a>
        <a href="{{ url('/brand/samsung') }}">
            <div class="pop_brnd_img">
                <img loading="lazy" src="{{ asset('images/samsung.webp') }}" alt="">
            </div>
        </a>
        <a href="{{ url('/brand/oneplus') }}">
            <div class="pop_brnd_img">
                <img loading="lazy" src="{{ asset('images/oneplus.webp') }}" alt="">
            </div>
        </a>
        <a href="{{ url('/brand/realme') }}">
            <div class="pop_brnd_img">
                <img loading="lazy" src="{{ asset('images/realme.webp') }}" alt="">
            </div>
        </a>
    </div>
</div>
<div class="article">
    <h1 class="title-h2">Latest Stories</h1>
    <div class="storie-box">
        @foreach ($articles->slice(0, 1) as $item)
        <a href="{{ url('article') }}/{{ $item->slug }}" class="top-wide">
            <div class="main-wide">
                <div class="img-box">
                    <img loading="lazy" src="{{ asset('uploads') }}/{{ $item->image }}" alt="{{ $item->title }}" alt="{{ $item->title }}">
                </div>
                <div class="str-detail">
                    <p class="time">{{ $item->created_at->diffForHumans() }}</p>
                    <p class="short-title">{{ $item->title }}</p>
                </div>
            </div>
        </a>
        @endforeach
        <div class="bottom-serialize">
            @foreach ($articles->slice(1, 5) as $item)
            <a href="{{ url('article') }}/{{ $item->slug }}" class="item-storie">
                <div class="sm-items">
                    <div class="img-box">
                        <img loading="lazy" src="{{ asset('uploads') }}/{{ $item->image }}" alt="{{ $item->title }}">
                    </div>
                    <div class="short-des">
                        <p class="time">{{ $item->created_at->diffForHumans() }}</p>
                        <p class="short-title">{{ $item->title }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
<div class="similar-device">
    <h2 class="similar-device-title">Latest Devices</h2>
    <div class="similar-wrapper">
      <ul class="clearfix">
        @foreach ($device_info->slice(0, 5) as $item)
        <li>
          <a title="{{ $item->title }}" class="similar-link" href="{{ url('/mobiles') }}/{{ $item->slug }}">
            <span>
              <img loading="lazy" src="{{ url('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">
            </span>
            <strong>{{ $item->title }}</strong>
          </a>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
  <div class="similar-device">
    <h2 class="similar-device-title">Upcoming Devices</h2>
    <div class="similar-wrapper">
      <ul class="clearfix">
        @foreach ($devices->slice(0, 5) as $item)
        <li>
          <a title="{{ $item->title }}" class="similar-link" href="{{ url('/mobiles') }}/{{ $item->slug }}">
            <span>
              <img loading="lazy" src="{{ url('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">
            </span>
            <strong>{{ $item->title }}</strong>
          </a>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
  <div class="article">
    <h2 class="title-h2">Latest Review</h2>
    <div class="top_stor_sec">
        <div class="stor_inner">
            @foreach ($articles as $item)
            <div class="stry">
                <a href="{{ url('article') }}/{{ $item->slug }}">
                    <div class="stry_detail">
                        <p class="stor_time">{{ $item->created_at->diffForHumans() }}</p>
                        <p class="stor_tit">{{ $item->title }}</p>
                    </div>
                    <div class="stor_img_div">
                        <img loading="lazy" src="{{ url('/uploads') }}/{{ $item->image }}" alt="{{ $item->title }}" alt="{{ $item->title }}">
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
  </div>
@endsection
@section('head')
    <style>
        body{
            background-color: #fff !important;
        }
    .article {
    padding: 12px 3.12% 10px 3.12%;
    width: 93.76%;
    box-sizing: unset;
}

.storie-box {
    width: 100%;
    display: inline-block;
}

.img-box {
    width: 100%;
    height: auto;
}

.str-detail {
    padding: 3px 10px;
}

p.time {
    font-size: 12px;
    color: #878787;
    height: 25px;
}

p.short-title {
    font-size: 14px;
    font-weight: 600;
    padding: 0px 0px 3px 0px;
    height: 35px;
    overflow: hidden;
    clear: both;
    text-overflow: ellipsis;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    display: -webkit-box;
    white-space: normal;
    color: #111;
    line-height: 20px;
    position: relative;
    top: -3px;
    height: auto;
    max-height: 35px;
}

.main-wide {
    border: 1px solid #e5e5e5;
    padding-bottom: 5px;
}
.bottom-serialize {
    overflow: auto;
    margin-top: 10px;
    white-space: nowrap;
}

.sm-items {
    width: 196px;
    display: inline-block;
    margin-right: 5px;
    overflow: hidden;
    border-radius: 4px;
    box-shadow: 0 2px 8px 0 rgb(0 0 0 / 8%);
    border: 1px solid #e5e5e5;
}

.short-des {
    padding: 3px 5px;
}


.short-des > .short-title {
    height: 79px !important;
    -webkit-line-clamp: 4;
    margin-bottom: 3px;
    line-height: 20px;
    padding: 0px 5px;
    max-height: initial;
}

.stor_inner {
    overflow-y: hidden;
    max-height: 475px;
}

.stry {
    border: solid 1px #f4f4f4;
    width: 100%;
    padding: 10px;
    height: 101px;
    display: flex;
    box-sizing: border-box;
    margin-bottom: 10px;
    border-radius: 4px;
}

.stry > a {
    display: flex;
    flex-direction: row;
}

.stry_detail {
    max-width: 60%;
    min-width: calc(100% - 150px);
    padding-right: 10px;
    box-sizing: border-box;
}

p.stor_time {
    font-size: 12px;
    color: #878787;
    height: 20px;
    line-height: normal;
}

p.stor_tit {
    font-size: 14px;
    font-weight: 600;
    padding: 0px 0px 3px 0px;
    height: 61px;
    overflow: hidden;
    clear: both;
    text-overflow: ellipsis;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    display: -webkit-box;
    white-space: normal;
    color: #111;
    line-height: 20px;
    position: relative;
    top: -1px;
}

.stor_img_div {
    min-width: 150px;
    max-width: 40%;
    height: 100%;
    overflow: hidden;
}

.stor_img_div > img {
    width: 100%;
}
h2.title-section {
    margin-bottom: 5px;
    color: var(--primary);
}
.brand-featurd {
    margin-top: 4px;
    overflow-x: scroll;
    overflow-y: hidden;
    white-space: nowrap;
    width: 100%;
}

.brand-featurd > a {
    background-color: #fff;
    border: 1px solid #e5e5e5;
    display: inline-block;
    margin: 0 5px 2px 0;
    overflow: hidden;
    text-align: center;
    vertical-align: middle;
    width: 42%;
    height: 70px !important;
    padding: 2% 0 !important;
    box-shadow: 0 2px 8px 0 rgb(0 0 0 / 8%);
}

.pop_brnd_img {
    width: 140px;
    height: 70px;
    white-space: normal;
    overflow: hidden;
    margin: 0px auto;
}

.pop_brnd_img > img {
    max-width: 100%;
    max-height: 100%;
    vertical-align: middle;
    margin: 15px auto;
    width: 120px;
}
.title-h2{
    text-transform: uppercase;
    font-weight: bold;
    margin: 0 0 10px 0;
}
h2.similar-device-title {
    padding-left: 10px;
    color: inherit;
}
    </style>
@endsection
