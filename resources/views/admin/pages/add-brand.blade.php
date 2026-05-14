@extends('admin.layout')
@section('content')
<div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
        <h1 class="app-page-title">Add Brands</h1>
        @if (session('massage'))
        <div class="alert alert-primary p-2" role="alert">
            {{session('massage')}}
        </div>
        @endif
        <div class="">
           <form action="{{route('insert.brand')}}" method="POST">
            @csrf
            <input name="brand_name" class="form-control" type="text" placeholder="Brand Name" required>
            <input name="brand_description" class="form-control  mt-2" type="text" placeholder="Brand Des">
            <input class="btn btn-success mt-2 mb-2" type="submit" value="Add Brand">
            @error('brand_name')
            <div class="alert alert-danger p-2">
                {{'Brand Alrady Added'}}
            @enderror
        </div>
           </form>
        </div>
    </div>
</div>
@endsection