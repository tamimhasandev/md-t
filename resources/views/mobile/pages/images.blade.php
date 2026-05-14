@extends('mobile.layout')
@foreach ($device as $item)
@section('title')
{{ $item->title }} images - {{ config('app.name') }}
@endsection
@section('content')
<h1 class="heading">{{ $item->title }} Images</h1>
    <div class="highlight">
        <div class="specs-short">
          <div class="wrapper">
            <div class="main-image">
              <a href="{{ url('/mobiles') }}/{{ $item->slug }}/images">
                <img src="{{ asset('uploads') }}/{{ $item->product_image }}" alt="">
              </a>
            </div>
            <div class="quick-specs">
                @php
                if (!preg_match('/(\d+(\.\d+)*)/', $item->Size, $matches)) {
                } else {$d_size = ($matches[1]);}
                $pixels =  str_replace(' ', '',strstr($item->Resolution,'p',true));
                $cam =  str_replace(' ', '',strstr($item->BackCamera,'MP',true));
                 $vid =  str_replace(' ', '',strstr($item->Video,'fps',true));
                 $bat =  str_replace(' ', '',strstr($item->Capacity,'m',true));
                 $ram =  strspn($item->RAM, "0123456789");
             @endphp
              <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px);">
                <ul class="quick-first" draggable="false">
                  <li id="icon" class="iconic icon-square">
                    <strong>
                      <span class="bold-ext">{{ $d_size }}"</span>
                    </strong>
                    <span class="ext-desc">{{  $pixels }} pixels</span>
                  </li>
                  <li id="icon" class="iconic icon-camera">
                    <strong>
                      <span class="bold-ext">{{ $cam }}MP</span>
                    </strong>
                    <span class="ext-desc">{{ $vid }}fps</span>
                  </li>
                  <li id="icon" class="iconic icon-cpu">
                    <strong>
                      <span class="bold-ext">{{ substr($item->RAM, 0, $ram) }}GB RAM</span>
                    </strong> 
                    <span style="height: 14px;" class="ext-desc">{{ $item->Chipset }}</span>
                  </li>
                  <li id="icon" class="iconic icon-car-battery">
                    <strong>
                      <span class="bold-ext">{{ $bat }}mAh</span>
                    </strong>
                    <span class="ext-desc">{{ $item->BatteryType }}</span>
                  </li>
                </ul>
                <div class="quick-last">
                  <span class="normal">
                    <i class="calander-icon"></i>
                    <span class="g-data">---------</span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="options">
          <span class="compare-btn">
            <a href="{{ url('/compare?device1=') }}{{ $item->slug }}">
            <i style="font-size: 27px;" class="icon-compare">
              <strong class="hits"></strong>
            </i><span class="options-title">Compare</span></a></span>
          <span class="image-btn">
            <a href="{{ url('/mobiles') }}/{{ $item->slug }}/images">
            <i class="icon-image">
              <strong class="hits"></strong>
            </i><span class="options-title">Images</span></a></span>
            <small class="login_alert"></small>
          <span id="Like" class="hits-rate">
            @if ($Like > 0)
            <i style="color: red;" class="icon-heart"></i> <span class="options-title liked">Liked</span>
            @else
            <i class="icon-heart"></i> <span class="options-title liked">Like</span>
            @endif
            </span>
            <span class="image-btn">
                <a href="{{ url('/mobiles') }}/{{ $item->slug }}">
                <i class="icon-specs">
                  <strong class="hits"></strong>
                </i><span class="options-title">Specs</span></a></span>
        </div>
      </div>
      <div class="images">

        <div class="more-images">
            @php
                $images = explode('|',$item->product_all_image);
            @endphp
            @foreach ($images as $itemImg)
            <div style="height: 100%" class="ev-thumb-item item">
                <img @if (!$item->product_all_image == NULL)
                src="{{ asset('uploads')}}/{{$itemImg}}"
                alt="{{ $item->title }}"
                @endif>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        LIKE = "{{ route('like.store') }}";
        LIKE_ID = "{{ $item->id }}";
      </script>
@endsection
@endforeach
@section('head')
<style>
.more-images {
    padding: 5px;
    margin-top: 10px;
}
.main-img {
    padding: 23px 60px;
}
    </style>
@endsection
@section('script')
    <script>
        likedevice()
    </script>
@endsection
@section('meta')
<meta name="description" content="{{ $item->title }} Images {{ date("Y") }} including unofficial & official price, full specifications, reviews, features, rating, news, compare, RAM">
@endsection