@extends('layouts.main')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $task->name }}</h5>
            <p class="card-text">{{ $task->description }}</p>
            <p class="card-text">Points: {{ $task->points }}</p>

            <!-- Add other task details as needed -->

            <a href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark">Back to Subject</a>
            <a href="{{ route( 'tasks.edit', ['task' => $task->id] ) }}" class="btn btn-outline-warning">Edit</a>

            <!-- Display solutions with borders -->
            <div class="border p-3 mb-3">
                @foreach ($task->solutions as $solution)
                <div class="mb-3">
                    <h6 class="mb-1">{{ $solution->description }}</h6>
                    <p class="mb-0"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                    @if ($solution->evaluation_points !== null)
                    <p class="mb-0"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                    @endif

                    <a href="{{ route('subjects.tasks.solutions.show', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-primary">Solution Details</a>

                    @if ($solution->evaluation_points === null)
                    <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning">Evaluate</a>
                    @endif
                </div>

                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection