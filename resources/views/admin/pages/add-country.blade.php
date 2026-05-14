@extends('admin.layout')
@section('content')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        <h1 class="app-page-title">Add Country</h1>
        @if (session('massage'))
        <div class="alert alert-primary p-2" role="alert">
            {{session('massage')}}
        </div>
        @endif
        <div class="">
           <form action="{{route('insert.country')}}" method="POST">
            @csrf
            <input name="CountryName" class="form-control" type="text" placeholder="Country Name" required>
            <input name="CountrySlug" class="form-control mt-2" type="text" placeholder="Country Slug" required>
            <input name="CountryShortForm" class="form-control mt-2" type="text" placeholder="Country Short Form" required>
            <input name="USD_RATE" class="form-control mt-2" type="number" step="0.01" placeholder="USD RATE" required>
            <input name="CurrencyIcon" class="form-control mt-2" type="text" placeholder="Currency Icon" required>
            <input name="CurrencyShortForm" class="form-control mt-2" type="text" placeholder="Currency Short Form" required>
            <input class="btn btn-success mt-2 mb-2" type="submit" value="Add">
        </div>
           </form>
        </div>
    </div>
</div>
@endsection