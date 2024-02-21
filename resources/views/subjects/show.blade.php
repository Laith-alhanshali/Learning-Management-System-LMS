@extends('layouts.subject-layout')
@section('page')

<!-- Main Content -->
<div class="container main-content">
    <div class="container-fluid py-5">
        <div class="row my-4">
            <div class="col-md-4">
                <img src="{{ $subject->image_url ? $subject->image_url : 'https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg' }}" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-8">
                <h1 class="display-4">{{ $subject->name }}</h1>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong class="text-primary">Code:</strong> {{ $subject->subject_code }}
                    </li>
                    <li class="mb-2">
                        <strong class="text-success">Credit:</strong> {{ $subject->credit_value }}
                    </li>
                    <li class="mb-2">
                        <strong class="text-info">Date of creation:</strong> {{ $subject->created_at->format('M d, Y') }}
                    </li>
                    <li>
                        <strong class="text-warning">Last modification:</strong> {{ $subject->updated_at->diffForHumans() }}
                    </li>
                </ul>
            </div>
        </div>


        <div class="mt-4">
            @if (Auth::user()->is_teacher && Auth::user()->id === $subject->teacher->id)
            <a href="{{ route('subjects.quizzes.create', ['subject' => $subject->id]) }}" class="btn btn-success btn-lg mr-2">Create New Quiz</a>
            <a href="{{ route('subjects.edit', ['subject' => $subject->id]) }}" class="btn btn-info btn-lg mr-2">Edit</a>
            <form action="{{ route('subjects.destroy', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger btn-lg">Delete</button>
            </form>
            @elseif (!Auth::user()->is_teacher)
            @if (Auth::user()->subjects->contains($subject))
            <form action="{{ route('subjects.drop', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to drop this subject?');">
                @csrf
                <button type="submit" class="btn btn-danger mr-2">Drop Subject</button>
            </form>
            @else
            <form action="{{ route('subjects.register') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                <button type="submit" class="btn btn-outline-success mr-2">Register</button>
            </form>

            @if (session('success'))
            <div class="alert alert-success mt-3" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            @endif
            @endif

        </div>
        <div class="row">
            <div class="col">
                <div class="bg-light p-4 rounded shadow-sm bg-light p-4 rounded border border-primary" style="margin-top: 20px;">
                    <h2 class="h4 mb-3">Subject Description</h2>
                    <p class="lead" style="white-space: pre-line;">{!! $subject->description !!}</p>
                </div>
            </div>
        </div>
        <div class="mt-4">
            @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))
            <div class="tasks-list-container bg-light p-4 rounded border border-primary">
                <h2 class="mb-3">Tasks</h2>
                <div class="list-group">
                    @foreach($subject->tasks as $task)
                    <div class="list-group-item list-group-item-action rounded shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Task: {{ $task->name }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $task->points }} Points</span>
                        </div>
                        <p class="mb-0">{!! $task->description !!}</p>
                        <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-primary btn-sm mt-2">Open</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection