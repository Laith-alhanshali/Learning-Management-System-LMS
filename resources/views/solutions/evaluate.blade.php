@extends('layouts.main')

@section('content')
<div class="container">
    <div class="card mt-4">
        <div class="card-body">
            <h2 class="card-title">{{ $solution->description }}</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Submitter:</strong> {{ $solution->submitter_name }}</li>
                <li class="list-group-item"><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</li>
                <li class="list-group-item"><strong>Submission Date:</strong> {{ $solution->submission_date }}</li>
            </ul>

            <form method="post" action="{{ route('subjects.tasks.solutions.update', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}">
                @csrf
                @method('PUT')

                <!-- Your form fields go here, for example: -->
                <div class="mb-3">
                    <label for="evaluation_points" class="form-label">Evaluation Points:</label>
                    <input type="number" name="evaluation_points" class="form-control" value="{{ $solution->evaluation_points }}" required>
                </div>

                <button type="submit" class="btn btn-success">Submit Evaluation</button>
            </form>

            <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-dark mt-3">Back to Task</a>
        </div>
    </div>
</div>
@endsection
