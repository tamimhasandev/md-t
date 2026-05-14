@extends('desktop.layout')
@section('deskbg')
<style type="text/css">
    .review-box::after {
    filter: none;
    background-repeat: no-repeat;
    background-size: cover;
    background-image: url({{ asset('images/user-using-mobile.jpeg') }});
    }
 </style>
@endsection
@section('other-page-title')
@foreach ($userdetail as $item)
<h1 class="other-page-title">User : {{ $item['name'] }} </h1>
@endforeach
@endsection
@section('content')
<div class="maker">
   <h2 class="other-second-head">Liked Devices</h2>
   <ul class="fev-items">
       @foreach ($liked as $item)
       <li><a href="{{ url('/mobiles') }}/{{ $item->slug }}"><img src="{{ asset('/uploads') }}/{{ $item->product_image }}" alt="">
        <strong>{{ $item->title }}</strong></a></li>
       @endforeach 
   </ul>
   {{ $liked->links() }}
 </div>
@endsection
@section('title')
@foreach ($userdetail as $item)
{{ $item['name'] }} | {{ config('app.name'); }}
@endforeach
@endsection