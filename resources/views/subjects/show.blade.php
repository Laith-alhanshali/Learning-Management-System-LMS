@extends('layouts.main')

@section('content')
<div class="container py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img src="{{ $subject->image_url ? $subject->image_url : 'https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg' }}" class="img-fluid">
            </div>
            <div class="col-md-8">
                <h1>{{ $subject->name }}</h1>
                <p>{{ $subject->description }}</p>
                <p><strong>Code:</strong> {{ $subject->subject_code }}</p>
                <p><strong>Credit:</strong> {{ $subject->credit_value }}</p>
                <p><strong>Date of creation:</strong> {{ $subject->created_at }}</p>
                <p><strong>Last modification:</strong> {{ $subject->updated_at }}</p>
            </div>
        </div>
    </div>

    <div class="container mt-3">
        @if (Auth::user()->is_teacher && Auth::user()->id === $subject->teacher->id)
            <a href="{{ route('subjects.tasks.create', ['subject' => $subject->id]) }}" class="btn btn-primary">Create New Task</a>
            <a href="{{ route('subjects.quizzes.create', ['subject' => $subject->id]) }}" class="btn btn-success">Create New Quiz</a>
            <a href="{{ route('subjects.edit', ['subject' => $subject->id]) }}" class="btn btn-info">Edit</a>
            <form action="{{ route('subjects.destroy', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        @elseif (!Auth::user()->is_teacher)
            <form action="{{ route('subjects.drop', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to drop this subject?');">
                @csrf
                <button type="submit" class="btn btn-danger">Drop Subject</button>
            </form>
        @endif
    </div>

    <div class="container mt-3">
        <div class="list-group">
            @foreach($subject->tasks as $task)
                <div class="list-group-item list-group-item-action" style="background-color: #CCE5FF">
                    <p class="d-flex justify-content-between align-items-center">
                        <span>
                            Task: {{ $task->name }}
                            <small>{{ $task->description }}</small>
                        </span>
                        <span class="badge badge-primary badge-pill">{{ $task->points }} Points</span>
                    </p>
                    <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-primary">Open</a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
