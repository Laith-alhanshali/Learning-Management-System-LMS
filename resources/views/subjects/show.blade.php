@extends('layouts.main')

@section('content')
<div class="container py-3">
  <h2>{{$subject->name}}</h2>
  <h6>{{$subject->description}}</h6>
  <a href="{{route ( 'subjects.tasks.create', ['subject' => $subject->id] )}}" class="btn btn-primary">create new Task</a>
  <a href="{{ route('subjects.quizzes.create', ['subject' => $subject->id]) }}" class="btn btn-success">Create New Quiz</a>
  <a href="/subjects/{{$subject['id']}}/edit" class="btn btn-info">Edit</a>
  <form action="/subjects/{{$subject['id']}}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-danger ">Delete</button>
  </form>
  <div class="list-group">
    @foreach($subject->tasks as $task)
    <div class="list-group-item list-group-item-action" style="background-color: #CCE5FF">
      <p class="d-flex justify-content-between align-items-center">
        <span>
          Task: {{ $task->name }}
          <small>{{ $task->description }}</small>
        </span>
        <!-- Add any other details you want to display -->
        <span class="badge badge-primary badge-pill">{{ $task->points }} Points</span>
      </p>
      <a href="{{ route( 'tasks.show', ['task' => $task->id] ) }}" class="btn btn-primary">Open</a>
      <!-- tasks.edit comes from php artisan route:list, and check which method you can use and how to use it -->
    </div>
    @endforeach
  </div>
</div>
@endsection