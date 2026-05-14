@extends('desktop.layout')
@foreach ($device as $item)
@section('title')
     {{ $item->title }} images - {{ config('app.name') }}
@endsection
@section('review-box-header')
<h1 class="phone-model-name">{{ $item->title }} Images</h1>
{{-- <ul class="post-social-shear">
    <li><i class="shear-icon"></i></li>
</ul> --}}
@endsection
@section('other-page-title')
    <div class="review-image">
       <a href="{{ url('/mobiles') }}/{{ $item->slug.'/images' }}"><img src="{{ asset('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}"></a>
    </div>
    <ul class="right-specs">
       <li class="pattern small-specs">
          <span class="pkg-normal"><i class="icon-calendar"></i>{{ $item->Released }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-dimensions"></i>{{ $item->Dimensions }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-operating-system"></i>{{ $item->OperatingSystem }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-cpu"></i>{{ $item->RAM }}</span>
       </li>
       <li class="light pattern help help-popularity">
          <strong class="accent">
          <i class="icon-rank"></i>{{ floor($item->Views/1250) }}%</strong>
          <span>{{ number_format($item->Views) }} hits</span>
       </li>
       <li style="cursor: pointer;" class="light pattern">
          <div class="specs-fans">
            @if ($Like > 0)
             <strong class="accent">
             <i style="color: #e50202;" class="icon-heart"></i>
             <small class="like-count">{{ $LikeCount }}</small>
             </strong>
             <span class="like-inf">Liked Device</span>
             @else
             <strong class="accent">
               <i class="icon-heart"></i>
               <small class="like-count">{{ $LikeCount }}</small>
               </strong>
               <span class="like-inf">Like Device</span>
             @endif
          </div>
       </li>
       <li title="Display size and resolution" class="info border-none">
          <i class="icon-square"></i>
          <strong class="accent">
            @php
                if (!preg_match('/(\d+(\.\d+)*)/', $item->Size, $matches)) {
                } else {$d_size = ($matches[1]);}
                $pixels =  str_replace(' ', '',strstr($item->Resolution,'p',true));
                $cam =  str_replace(' ', '',strstr($item->BackCamera,'MP',true));
                 $vid =  str_replace(' ', '',strstr($item->Video,'fps',true));
                 $bat =  str_replace(' ', '',strstr($item->Capacity,'m',true));
                 $ram =  strspn($item->RAM, "0123456789");
             @endphp
             <span>{{ $d_size }}"</span>
             <div>{{  $pixels }} pixels</div>
          </strong>
       </li>
       <li title="Camera Information" class="info">
          <i class="icon-camera"></i>
          <strong class="accent">
             <span>{{ $cam }}<span class="ext-specs">MP</span></span>
             <div>{{ $vid }}fps</div>
          </strong>
       </li>
       <li title="RAM Information" class="info">
          <i class="icon-cpu"></i>
          <strong class="accent">
          <span>{{ substr($item->RAM, 0, $ram) }}<span class="ext-specs">GB RAM</span></span>
          </strong>
          <div style="font-size: 16px;">{{ $item->Chipset }}</div>
       </li>
       <li title="Battery Information" class="info">
          <i class="icon-car-battery"></i>
          <strong class="accent">
             <span>{{ $bat }}<span class="ext-specs">mAh</span></span>
             <div>{{ $item->BatteryType }}</div>
          </strong>
       </li>
       <span class="login-alert"></span>
    </ul>
@endsection
@section('specs-option')
<ul class="specs-list-main">
    <li class="specs-option-list">
       <a href="{{ url('/mobiles') }}/{{ $item->slug }}"><i class="icon-specs"></i>Specifications</a>
    </li>
    <li class="specs-option-list">
       <a href="{{ url('/compare?device1=') }}{{ $item->slug }}"><i class="icon-compare"></i>Compare</a>
    </li>
    <li class="specs-option-list">
       <a href="{{ url('/mobiles') }}/{{ $item->slug }}/#comments"><i class="icon-comment"></i>Comments</a>
    </li>
 </ul>
 <script>
   LIKE = "{{ route('like.store') }}";
   devid = "{{ $item->id }}";
   LIKE_ID = "{{ $item->id }}";
 </script>
@endsection
@php
    if($item->Color == NULL){
    $bg = "#43a9ee";}else {$bg = $item->Color;}
@endphp
@section('deskbg')
<style type="text/css">
    .review-box::after {background:{{ $bg }};}
</style>
@endsection
@section('content')
<div class="more-images">
    @php
        $images = explode('|',$item->product_all_image);
    @endphp
    @foreach ($images as $itemImg)
    <div style="height: 100%" class="ev-thumb-item item">
        <img style="width:100%" @if (!$item->product_all_image == NULL)
        src="{{ asset('uploads')}}/{{$itemImg}}"
        alt="{{ $item->title }}"
        @endif>
        </div>
    @endforeach
</div>
@endsection
@endforeach
@section('meta')
<meta name="description" content="{{ $item->title }} Images {{ date("Y") }} including unofficial & official price, full specifications, reviews, features, rating, news, compare, RAM">
@endsection
@section('head')
   <style>
      .more-images {
    margin-top: 10px;
}
   </style>
@endsection