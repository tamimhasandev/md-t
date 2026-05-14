
@extends('mobile.layout')
@section('content')
@foreach ($userdetail as $item)
<div class="profile">
    <div class="profile-logo">
        <div class="logo-wrapper">
            @if (!$item['avatar'] == NULL)
                <img src="{{ $item['avatar'] }}">
                @else
                <span>T</span>
            @endif
        </div>
        <h1 class="username">{{ $item['name'] }}</h1>
    </div>
</div>
<h2 class="liked-devices">Liked Devices</h2>
<div class="maker">
    <ul class="maker-wrapper">
        @foreach ($liked as $item)
        <li><a href="{{ url('mobiles/'.$item->slug) }}"><img src="{{ asset('uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}"><strong>{{ $item->title }}</strong></a></li>
        @endforeach
    </ul>
    {{ $liked->links() }}
</div>
<div class="button"><a href="{{ url('/user/logout') }}">Logout</a></div>
@endforeach
@endsection
@section('head')
<style>
    nav{
        display: flex;
    justify-content: center;
    }
.button > a {
    display: inline-block;
    background: var(--header-color);
    color: #fff;
    padding: 5px;
    border-radius: 4px;
    margin-left: 10px;
    font-size: 13px;
}
 .logo-wrapper {
    width: 65px;
    height: 65px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 30px;
    background: var(--gizbird-color);
    color: #fff;
    border-radius: 50%;
    margin: auto;
    overflow: hidden;
}
h2.liked-devices {
    padding-left: 10px;
    font-weight: 600;
}
.profile {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 20px 0;
}
    h1.username {
font-size: 20px;
font-weight: 700;
}
.maker-content {
padding: 10px;
}
h3.fav {
padding-top: 5px;
color: var(--gizbird-red);
}
.fav-items>ul>li>a {
display: block;
border-bottom: 1px solid var(--color-separator-light);
padding: 15px 10px;
font-weight: 700;
font-size: 15px;
position: relative;
}

.fav-items>ul>li>a>img {
max-height: 100px;
width: 75px;
}

.fav-items>ul>li>a>strong {
padding: 0 25px 0 10px;
position: absolute;
top: 44.5%;
}
</style>
@endsection
