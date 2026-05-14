@extends('mobile.layout')
@section('content')
<h1 class="brand-title">{{ $brand_name }} Devices </h1>
<div class="maker">
    <ul class="maker-wrapper">
        @foreach ($device_info as $item)
        <li><a href="{{ url('mobiles/'.$item->slug) }}"><img loading="lazy" src="{{ asset('uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}"><strong>{{ $item->title }}</strong></a></li>
        @endforeach
    </ul>
    {{ $device_info->links() }}
</div>
@endsection
@section('title')
{{ $brand_name }} - {{ config('app.name') }}
@endsection

@section('head')

@endsection
@section('meta')
<meta name="description" content="latest mobiles from  {{ $brand_name }} Official Unofficial Price and Full Specifications Rating Review.">
@endsection