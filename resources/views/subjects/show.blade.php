@extends('layouts.main')

@section('content')
<div class="container py-3">
  <h2>{{$subject->name}}</h2>
  <a href="{{route ( 'subjects.tasks.create', ['subject' => $subject->id] )}}" class="btn btn-primary">Add new track</a>
  <a href="/subjects/{{$subject['id']}}/edit" class="btn btn-secondary">Edit</a>
  <form action="/subjects/{{$subject['id']}}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-danger ">Delete</button>
  </form>
  <div class="list-group">
    @foreach($subject->tasks as $task)
    <a href="#" class="list-group-item list-group-item-action" style="background-color: #bbb7b4">
      <p class="d-flex justify-content-between align-items-center">
        <span>
          Task: {{ $task->name }}
          <small>{{ $task->description }}</small>
        </span>
        <!-- Add any other details you want to display -->
        <span class="badge badge-primary badge-pill">{{ $task->points }} Points</span>
      </p>
    </a>
    @endforeach
  </div>
</div>
@endsection