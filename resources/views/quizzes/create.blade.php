@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4 text-center">Create Quiz</h2>
        <form id="quizForm" action="{{ route('quizzes.processTypeSelection', ['subject' => $subject->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="quiz_title" class="form-label">Quiz Title:</label>
                <input type="text" class="form-control @error('quiz_title') is-invalid @enderror" id="quiz_title" name="quiz_title" value="{{ old('quiz_title') }}" required>
                @error('quiz_title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="quiz_deadline" class="form-label">Quiz Deadline:</label>
                <input type="datetime-local" class="form-control @error('quiz_deadline') is-invalid @enderror" id="quiz_deadline" name="quiz_deadline" value="{{ old('quiz_deadline') }}" required>
                @error('quiz_deadline')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="quiz_time" class="form-label">Quiz Time Limit (minutes):</label>
                <input type="number" class="form-control @error('quiz_time') is-invalid @enderror" id="quiz_time" name="quiz_time" value="{{ old('quiz_time') }}" required>
                @error('quiz_time')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="quiz_type" class="form-label">Select Quiz Type:</label>
                <select class="form-control @error('quiz_type') is-invalid @enderror" id="quiz_type" name="quiz_type" required>
                    <option value="" disabled selected>Select type</option>
                    <option value="multiple_choice" {{ old('quiz_type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                    <option value="essay" {{ old('quiz_type') == 'essay' ? 'selected' : '' }}>Essay</option>
                    <option value="select_correct" {{ old('quiz_type') == 'select_correct' ? 'selected' : '' }}>Select Correct Answer</option>
                    <!-- Add more options for other question types -->
                </select>
                @error('quiz_type')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg">Continue</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('quizForm').addEventListener('submit', function(event) {
        // Validate the form before submission
        var isValid = true;
        var fields = ['quiz_title', 'quiz_deadline', 'quiz_time', 'quiz_type'];
        
        fields.forEach(function(field) {
            var input = document.getElementById(field);
            if (!input.value) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            event.preventDefault(); // Prevent the default form submission
            Swal.fire({
                icon: 'error',
                title: 'Form Incomplete',
                text: 'Please fill in all fields before submitting.',
                showConfirmButton: true
            });
        } else {
            this.submit();
        }
    });
</script>
@endsection

<style>
    .card {
        border-radius: 15px;
        background-color: #f8f9fa;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        transition: box-shadow 0.3s, border-color 0.3s;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s, border-color 0.3s;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .invalid-feedback {
        font-size: 0.875em;
    }
</style>
