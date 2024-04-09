@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Create Multiple Choice Quiz</h2>
        <form id="multipleChoiceForm" action="{{ route('quizzes.storeMultipleChoice', ['subject' => $subject]) }}" method="post">
            @csrf
            <!-- <div class="mb-3">
                <label for="quiz_title" class="form-label">Quiz Title:</label>
                <input type="text" class="form-control" id="quiz_title" name="quiz_title" value="{{ old('quiz_title') }}" placeholder="Enter quiz title">
            </div> -->
            <!-- Question 1 -->
            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
            <h3>{$quiz->id}</h3>
            <div class="card mb-4 question-item">
                <div class="card-header">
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
                        <textarea class="form-control" id="question1" name="questions[]" rows="3">{{ old('questions.0') }}</textarea>
                        @error('questions.0')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Options for Question 1 -->
                    <div class="options-container">
                        <div class="option-item mb-3">
                            <label for="question1_option_a">Option A:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="options[0][]" value="{{ old('options.0.0') }}">
                                <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>

                        <div class="option-item mb-3">
                            <label for="question1_option_b">Option B:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="options[0][]" value="{{ old('options.0.1') }}">
                                <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Add Option Button for Question 1 -->
                    <button type="button" class="btn btn-secondary add-option-btn"><i class="fas fa-plus"></i> Add Option</button>
                </div>
            </div>


            <!-- Add Question Button -->
            <button type="button" id="addQuestionBtn" class="btn btn-secondary mb-3"><i class="fas fa-plus"></i> Add Question</button>

            <button type="submit" class="btn btn-primary">Create Quiz</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('addQuestionBtn').addEventListener('click', function() {
        var questionItems = document.querySelectorAll('.question-item');
        var newQuestionIndex = questionItems.length;

        // Create a new question item
        var newQuestionItem = document.createElement('div');
        newQuestionItem.classList.add('card', 'mb-4', 'question-item');
        newQuestionItem.innerHTML = `
            <div class="card-header">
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
                    <textarea class="form-control" id="question${newQuestionIndex + 1}" name="questions[${newQuestionIndex}]" rows="3"></textarea>
                </div>
                
                <!-- Options for the new question -->
                <div class="options-container">
                    <div class="option-item mb-3">
                        <label for="question${newQuestionIndex + 1}_option_A">Option A:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="options[${newQuestionIndex}][]" value="">
                            <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>

                    <div class="option-item mb-3">
                        <label for="question${newQuestionIndex + 1}_option_B">Option B:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="options[${newQuestionIndex}][]" value="">
                            <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Add Option Button for the new question -->
                <button type="button" class="btn btn-secondary add-option-btn"><i class="fas fa-plus"></i> Add Option</button>
            </div>
        `;

        // Append the new question item to the form
        document.getElementById('multipleChoiceForm').insertBefore(newQuestionItem, document.getElementById('addQuestionBtn'));

        // Update indices for existing questions and options
        updateIndices();
    });

    // Add Option Button functionality
    document.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('add-option-btn')) {
            var optionsContainer = event.target.previousElementSibling;
            var optionIndex = optionsContainer.querySelectorAll('.option-item').length;

            var newOptionItem = document.createElement('div');
            newOptionItem.classList.add('option-item', 'mb-3');
            newOptionItem.innerHTML = `
                <label for="option_${String.fromCharCode(65 + optionIndex)}">Option ${String.fromCharCode(65 + optionIndex)}:</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="options[${optionsContainer.dataset.questionIndex}][]" value="">
                    <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                </div>
            `;

            optionsContainer.appendChild(newOptionItem);

            // Update indices for existing questions and options
            updateIndices();
        }
    });

    // Delete option functionality
    document.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('delete-option-btn')) {
            event.target.closest('.option-item').remove();

            // Update indices for existing questions and options
            updateIndices();
        }
    });

    // Delete question functionality
    document.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('delete-question-btn')) {
            event.target.closest('.question-item').remove();

            // Update indices for existing questions and options
            updateIndices();
        }
    });

    // Function to update indices for questions and options
    function updateIndices() {
        var questionItems = document.querySelectorAll('.question-item');
        questionItems.forEach(function(questionItem, questionIndex) {
            // Update question index
            var questionTitle = questionItem.querySelector('.card-header .card-title');
            questionTitle.textContent = 'Question ' + (questionIndex + 1);

            // Update question textarea name attribute
            var questionTextarea = questionItem.querySelector('textarea');
            questionTextarea.setAttribute('name', 'questions[' + questionIndex + ']');

            // Update options container dataset index
            var optionsContainer = questionItem.querySelector('.options-container');
            optionsContainer.dataset.questionIndex = questionIndex;

            // Update options indices
            var optionItems = questionItem.querySelectorAll('.option-item');
            optionItems.forEach(function(optionItem, optionIndex) {
                var optionLabel = optionItem.querySelector('label');
                var optionInput = optionItem.querySelector('input');
                optionLabel.setAttribute('for', 'question' + (questionIndex + 1) + '_option_' + String.fromCharCode(65 + optionIndex));
                optionInput.setAttribute('name', 'options[' + questionIndex + '][]');
            });
        });
    }
</script>
@endsection