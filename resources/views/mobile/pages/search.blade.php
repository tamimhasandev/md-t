@extends('mobile.layout')
@section('content')
<h1 class="brand-title">{{ "Search for : " }} {{ $search_Query }} </h1>
<div class="maker">
    <ul class="maker-wrapper">
        @foreach ($device_info as $item)
        <li><a href="{{ url('mobiles/'.$item->slug) }}"><img src="{{ asset('uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}"><strong>{{ $item->title }}</strong></a></li>
        @endforeach
    </ul>
</div>
@endsection
@section('title')
    {{ config('app.name') }} - {{ "search" }}
@endsection
@section('head')

@endsection