@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Solution Details</h5>
                <p><strong>Description:</strong> {{ $solution->description }}</p>
                <p><strong>Submitter Name:</strong> {{ $solution->submitter_name }}</p>
                <p><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</p>
                <p><strong>Submission Date:</strong> {{ $solution->submission_date }}</p>
                <p><strong>Evaluation points:</strong> {{ $solution->evaluation_points }}</p>
                <!-- Add other details as needed -->

                <!-- Back Button -->
                <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-secondary">Back to Task</a>
            </div>
        </div>
    </div>
@endsection
