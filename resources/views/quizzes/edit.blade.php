@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Edit Quiz</h2>
        <form action="{{ route('quizzes.update', ['subject' => $subject->id, 'quiz' => $quiz->id]) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="quiz_title" class="form-label">Quiz Title:</label>
                <input type="text" class="form-control" id="quiz_title" name="quiz_title" value="{{ old('quiz_title', $quiz->title) }}">
            </div>
            <div class="mb-3">
                <label for="quiz_deadline" class="form-label">Quiz Deadline:</label>
                <input type="datetime-local" class="form-control" id="quiz_deadline" name="quiz_deadline" value="{{ old('quiz_deadline', $quiz->quiz_deadline ? \Carbon\Carbon::parse($quiz->quiz_deadline)->format('Y-m-d\TH:i') : '') }}">
            </div>
            <div class="mb-3">
                <label for="quiz_time" class="form-label">Quiz Time Limit (minutes):</label>
                <input type="number" class="form-control" id="quiz_time" name="quiz_time" value="{{ old('quiz_time', $quiz->quiz_time) }}">
            </div>
            <div class="mb-3">
                <label for="quiz_type" class="form-label">Select Quiz Type:</label>
                <select class="form-control" id="quiz_type" name="quiz_type">
                    <option value="multiple_choice" {{ old('quiz_type', $quiz->type) == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                    <option value="essay" {{ old('quiz_type', $quiz->type) == 'essay' ? 'selected' : '' }}>Essay</option>
                    <option value="select_correct" {{ old('quiz_type', $quiz->type) == 'select_correct' ? 'selected' : '' }}>Select Correct Answer</option>
                    <!-- Add more options for other question types -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Quiz</button>
        </form>
    </div>
</div>
@endsection
