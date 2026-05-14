@extends('admin.layout')
@section('content')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        <h1 class="app-page-title">Update Country</h1>
        @if (session('massage'))
        <div class="alert alert-primary p-2" role="alert">
            {{session('massage')}}
        </div>
        @endif
        <div class="">
            @foreach ($country as $item)
           <form action="{{route('update.country')}}" method="POST">
            @csrf
            <input value="{{  $item->id }}" name="id" type="hidden">
            <input value="{{  $item->CountryName }}" name="CountryName" class="form-control" type="text" placeholder="Country Name" required>
            <input value="{{  $item->CountrySlug }}" name="CountrySlug" class="form-control mt-2" type="text" placeholder="Country Slug" required>
            <input value="{{  $item->CountryShortForm }}" name="CountryShortForm" class="form-control mt-2" type="text" placeholder="Country Short Form" required>
            <input value="{{  $item->USD_RATE }}" name="USD_RATE" class="form-control mt-2" type="number" placeholder="USD RATE" required>
            <input value="{{  $item->CurrencyIcon }}" name="CurrencyIcon" class="form-control mt-2" type="text" placeholder="Currency Icon" required>
            <input value="{{  $item->CurrencyShortForm }}" name="CurrencyShortForm" class="form-control mt-2" type="text" placeholder="Currency Short Form" required>
            <input class="btn btn-success mt-2 mb-2" type="submit" value="Update">
            @endforeach
        </div>
           </form>
        </div>
    </div>
</div>
@endsection