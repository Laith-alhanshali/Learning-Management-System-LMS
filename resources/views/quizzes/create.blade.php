@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Create Quiz</h2>
        <form id="quizForm" action="{{ route('quizzes.processTypeSelection', ['subject' => $subject->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="quiz_title" class="form-label">Quiz Title:</label>
                <input type="text" class="form-control" id="quiz_title" name="quiz_title">
            </div>
            <div class="mb-3">
                <label for="quiz_deadline" class="form-label">Quiz Deadline:</label>
                <input type="datetime-local" class="form-control" id="quiz_deadline" name="quiz_deadline">
            </div>
            <div class="mb-3">
                <label for="quiz_time" class="form-label">Quiz Time Limit (minutes):</label>
                <input type="number" class="form-control" id="quiz_time" name="quiz_time">
            </div>
            <div class="mb-3">
                <label for="quiz_type" class="form-label">Select Quiz Type:</label>
                <select class="form-control @error('quiz_type') is-invalid @enderror" id="quiz_type" name="quiz_type">
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="essay">Essay</option>
                    <option value="select_correct">Select Correct Answer</option>
                    <!-- Add more options for other question types -->
                </select>
                @error('quiz_type')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Continue</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('quizForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission
        
        // Now submit the form
        this.submit();
    });
</script>
@endsection
