@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Create Select Correct Option Quiz</h2>
        <form id="selectCorrectForm" action="{{ route('quizzes.storeSelectCorrect', ['subject' => $subject]) }}" method="post">
            @csrf
            <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">

            <!-- Default Question with Options -->
            <div class="card mb-4 question-item">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Question 1</h5>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-danger delete-question-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="question1">Question:</label>
                        <textarea class="form-control @error('questions.0') is-invalid @enderror" id="question1" name="questions[]" rows="3">{{ old('questions.0') }}</textarea>
                        @error('questions.0')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="points1">Points:</label>
                        <input type="number" class="form-control @error('points.0') is-invalid @enderror" id="points1" name="points[]" value="{{ old('points.0') }}" min="1">
                        @error('points.0')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="options-container">
                        <div class="option-item mb-3">
                            <label for="question1_option_0">Option A:</label>
                            <div class="input-group align-items-center">
                                <input type="text" class="form-control @error('options.0.0') is-invalid @enderror" name="options[0][]" value="{{ old('options.0.0') }}">
                                <div class="form-check ms-3">
                                    <input type="checkbox" name="correct_options[0][]" value="0" class="form-check-input">
                                </div>
                                <button type="button" class="btn btn-danger delete-option-btn ms-3"><i class="fas fa-trash-alt"></i></button>
                            </div>
                            @error('options.0.0')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="option-item mb-3">
                            <label for="question1_option_1">Option B:</label>
                            <div class="input-group align-items-center">
                                <input type="text" class="form-control @error('options.0.1') is-invalid @enderror" name="options[0][]" value="{{ old('options.0.1') }}">
                                <div class="form-check ms-3">
                                    <input type="checkbox" name="correct_options[0][]" value="1" class="form-check-input">
                                </div>
                                <button type="button" class="btn btn-danger delete-option-btn ms-3"><i class="fas fa-trash-alt"></i></button>
                            </div>
                            @error('options.0.1')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary add-option-btn" data-question-index="0"><i class="fas fa-plus"></i> Add Option</button>
                </div>
            </div>

            <!-- Add Question Button -->
            <button type="button" id="addQuestionBtn" class="btn btn-secondary mb-3"><i class="fas fa-plus"></i> Add Question</button>

            <button style="margin-bottom: 13px;" type="submit" class="btn btn-primary">Create Quiz</button>
        </form>
    </div>
</div>


<script>
    document.getElementById('addQuestionBtn').addEventListener('click', function() {
        var questionItemsContainer = document.getElementById('selectCorrectForm');
        var newQuestionIndex = questionItemsContainer.querySelectorAll('.question-item').length;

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
                    <textarea class="form-control" id="question${newQuestionIndex + 1}" name="questions[]" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="points${newQuestionIndex + 1}">Points:</label>
                    <input type="number" class="form-control" id="points${newQuestionIndex + 1}" name="points[]" value="1" min="1">
                </div>
                <div class="options-container">
                    <div class="option-item mb-3">
                        <label for="question${newQuestionIndex + 1}_option_0">Option A:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="options[${newQuestionIndex}][]" value="">
                            <input type="checkbox" name="correct_options[${newQuestionIndex}][]" value="0">
                            <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                    <div class="option-item mb-3">
                        <label for="question${newQuestionIndex + 1}_option_1">Option B:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="options[${newQuestionIndex}][]" value="">
                            <input type="checkbox" name="correct_options[${newQuestionIndex}][]" value="1">
                            <button type="button" class="btn btn-danger delete-option-btn"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary add-option-btn" data-question-index="${newQuestionIndex}"><i class="fas fa-plus"></i> Add Option</button>
            </div>
        `;

        // Append the new question item to the form
        questionItemsContainer.insertBefore(newQuestionItem, document.getElementById('addQuestionBtn'));

        // Update indices for existing questions and options
        updateIndices();
    });

    // Add Option Button functionality
    document.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('add-option-btn')) {
            var questionIndex = event.target.getAttribute('data-question-index');
            var optionsContainer = event.target.closest('.question-item').querySelector('.options-container');
            var optionIndex = optionsContainer.querySelectorAll('.option-item').length;

            var newOptionItem = document.createElement('div');
            newOptionItem.classList.add('option-item', 'mb-3');
            newOptionItem.innerHTML = `
                <label for="option_${questionIndex}_${optionIndex}">Option ${String.fromCharCode(65 + optionIndex)}:</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="options[${questionIndex}][]" value="">
                    <input type="checkbox" name="correct_options[${questionIndex}][]" value="${optionIndex}">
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

            // Update question points input name attribute
            var questionPointsInput = questionItem.querySelector('input[type="number"]');
            questionPointsInput.setAttribute('name', 'points[' + questionIndex + ']');

            // Update options container dataset index
            var optionsContainer = questionItem.querySelector('.options-container');
            optionsContainer.dataset.questionIndex = questionIndex;

            // Update options indices
            var optionItems = questionItem.querySelectorAll('.option-item');
            optionItems.forEach(function(optionItem, optionIndex) {
                var optionLabel = optionItem.querySelector('label');
                var optionInput = optionItem.querySelector('input[type="text"]');
                var optionCheckbox = optionItem.querySelector('input[type="checkbox"]');
                optionLabel.setAttribute('for', 'option_' + questionIndex + '_' + optionIndex);
                optionInput.setAttribute('name', 'options[' + questionIndex + '][]');
                optionCheckbox.setAttribute('name', 'correct_options[' + questionIndex + '][]');
                optionCheckbox.setAttribute('value', optionIndex);
            });
        });
    }
</script>
@endsection