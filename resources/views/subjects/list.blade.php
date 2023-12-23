@extends('layouts.main')

@section('content')
<div class="container">
  <div class="row">
    @foreach($subjects as $subject)
    <div class="col-sm-3 my-3">
      <div class="card h-100">
        @if ($subject['image_url'])
        <img src="{{ $subject['image_url'] }}" class="card-img-top">
        @else
        <img src="https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg" class="card-img-top">
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $subject['name'] }} </h5>
          <!-- <p class="card-text">{{ $subject['description'] }}</p> -->
          <p class="card-text"><small class="text-muted">Last updated {{$subject->updated_at}}</small></p>
          <p class="card-text"><small class="text-muted">credit value {{$subject->credit_value}}</small></p>
          <a href="/subjects/{{$subject['id']}}" class="btn btn-primary">Open</a>
        </div>
      </div>
    </div>
    @endforeach



    <div class="col-sm-3 my-3">
      <div class="card h-100">
        <a href="/subjects/create" class="btn btn-secondary h-100 pt-5">Create a new subject</a>
      </div>
    </div>

    @endsection