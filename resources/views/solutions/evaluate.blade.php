@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $solution->description }}</h5>
                <p class="mb-0"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>
                <p class="mb-0"><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</p>
                <p class="mb-0"><strong>Submission Date:</strong> {{ $solution->submission_date }}</p>

                <form method="post" action="{{ route('subjects.tasks.solutions.update', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}">
                    @csrf
                    @method('PUT')

                    <!-- Your form fields go here, for example: -->
                    <div class="mb-3">
                        <label for="evaluation_points">Evaluation Points:</label>
                        <input type="number" name="evaluation_points" value="{{ $solution->evaluation_points }}" required>
                    </div>

                    <button type="submit" class="btn btn-success">Submit Evaluation</button>
                </form>

                <a href="{{ route('subjects.tasks.solutions.show', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-secondary mt-3">Back to Solution Details</a>
            </div>
        </div>
    </div>
@endsection
