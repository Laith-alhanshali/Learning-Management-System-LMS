@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4 rounded">
        <h2 class="card-title mb-4">Create Essay Quiz</h2>
        <form id="essayQuizForm" action="{{ route('quizzes.storeEssay', ['subject' => $subject]) }}" method="post">
            @csrf
            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

            <!-- Default Question with Options -->
            <div class="card mb-4 question-item shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title mb-0">Question 1</h5>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-danger delete-question-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="question1">Question:</label>
                        <textarea class="form-control tinymce-editor @error('questions.0') is-invalid @enderror" id="question1" name="questions[]" rows="3">{{ old('questions.0') }}</textarea>
                        @error('questions.0')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="points1">Points:</label>
                        <input type="number" class="form-control @error('points.0') is-invalid @enderror" id="points1" name="points[]" value="{{ old('points.0') }}" min="1">
                        @error('points.0')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Hidden input for essay option -->
                    <input type="hidden" name="options[0][]" value="">
                </div>
            </div>

            <!-- Add Question Button -->
            <button type="button" id="addQuestionBtn" class="btn btn-secondary mb-3"><i class="fas fa-plus"></i> Add Question</button>

            <button style="margin-bottom: 13px;" type="submit" class="btn btn-primary">Create Quiz</button>
        </form>
    </div>
</div>

<script src="https://cdn.tiny.cloud/1/x279vwxc4onreg9yjnmsaw821m95446pnyin8fwqz27qi5ky/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    function initTinyMCE(selector) {
        tinymce.init({
            selector: selector,
            plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor | link image | removeformat | code | subscript superscript | mathsymbol formula | media table | searchreplace | visualblocks code fullscreen insertdatetime | wordcount',
            height: 400,
            content_css: '//www.tiny.cloud/css/codepen.min.css',
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initTinyMCE('.tinymce-editor');
    });

    document.getElementById('addQuestionBtn').addEventListener('click', function() {
        var questionItemsContainer = document.getElementById('essayQuizForm');
        var newQuestionIndex = questionItemsContainer.querySelectorAll('.question-item').length;

        // Create a new question item
        var newQuestionItem = document.createElement('div');
        newQuestionItem.classList.add('card', 'mb-4', 'question-item', 'shadow-sm');
        newQuestionItem.innerHTML = `
            <div class="card-header bg-primary text-white">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title mb-0">Question ${newQuestionIndex + 1}</h5>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-danger delete-question-btn"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="question${newQuestionIndex + 1}">Question:</label>
                    <textarea class="form-control tinymce-editor" id="question${newQuestionIndex + 1}" name="questions[]" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="points${newQuestionIndex + 1}">Points:</label>
                    <input type="number" class="form-control" id="points${newQuestionIndex + 1}" name="points[]" value="1" min="1">
                </div>
                <!-- Hidden input for essay option -->
                <input type="hidden" name="options[${newQuestionIndex}][]" value="">
            </div>
        `;

        // Append the new question item to the form
        questionItemsContainer.insertBefore(newQuestionItem, document.getElementById('addQuestionBtn'));

        // Reinitialize TinyMCE for the new textarea
        initTinyMCE(`#question${newQuestionIndex + 1}`);
    });

    // Delete question functionality
    document.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('delete-question-btn')) {
            event.target.closest('.question-item').remove();
        }
    });
</script>
@endsection
