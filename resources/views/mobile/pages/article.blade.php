@extends('mobile.layout')
@foreach ($articles as $item)
@section('title')
{{ $item->title }} - {{config('app.name') }}
@endsection
@section('meta')
<meta name="description" content="{{ $item->title }}">
@endsection
@section('content')
    <div class="article">
        <h1 class="heading-article">{{ $item->title }}</h1>
        <p class="meta">By <strong>Team</strong> - <span>Published On: {{ $item->created_at->format('d M Y') }}</span></p>
        <div class="thum">
            <img loading="lazy" src="{{ asset('uploads') }}/{{ $item->image }}" alt="">
        </div>
        <div class="article-desc">
            {!! $item->description !!}
        </div>
    </div>
    <div class="article">
        <div class="top_stor_sec">
            <div class="stor_inner">
                @foreach ($articlesRelated as $item)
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
@endforeach
@section('head')
    <style>
        .stor_inner {
    overflow-y: hidden;
    max-height: 475px;
}
.article-desc > p > strong {
    font-weight: 500;
    font-family: system-ui;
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
.article{margin: 10px;}
h1.heading-article {
    font-size: 20px;}
body{
    background-color: #fff;
}
.article-desc > p {
    font-family: specs;
    margin: 15px 0;
    font-size: 16px !important;
    text-transform: none !important;
    line-height: 26px;
}
p.meta {
    font-size: 12px;
    color: #7d7d7d;
    margin-top: 5px;
}
.article-desc > h2,h3 {
    font-size: 20px !important;
    line-height: 28px;
    margin: 15px 0;
    font-weight: bold;
}
h1{
    font-size: 20px !important;
    line-height: 28px;
    font-weight: bold;
}
.thum {
    margin: 10px 0;
}
.article-desc > p> a {
    color: var(--primary);
}
p.meta > strong {
    font-weight: 600;
}
    </style>
@endsection