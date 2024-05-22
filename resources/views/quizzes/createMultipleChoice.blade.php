@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4 rounded">
        <h2 class="card-title mb-4">Create Multiple Choice Quiz</h2>
        <form id="multipleChoiceForm" action="{{ route('quizzes.storeMultipleChoice', ['subject' => $subject]) }}" method="post">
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
                        <textarea class="form-control @error('questions.0') is-invalid @enderror" id="question1" name="questions[]" rows="3">{{ old('questions.0') }}</textarea>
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
                    <div class="options-container">
                        <div class="option-item mb-3">
                            <label for="question1_option_0">Option A:</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('options.0.0') is-invalid @enderror" name="options[0][]" value="{{ old('options.0.0') }}">
                                <input type="radio" name="correct_option[0]" value="0" class="ms-2">
                                <button type="button" class="btn btn-danger delete-option-btn ms-2"><i class="fas fa-trash-alt"></i></button>
                            </div>
                            @error('options.0.0')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="option-item mb-3">
                            <label for="question1_option_1">Option B:</label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('options.0.1') is-invalid @enderror" name="options[0][]" value="{{ old('options.0.1') }}">
                                <input type="radio" name="correct_option[0]" value="1" class="ms-2">
                                <button type="button" class="btn btn-danger delete-option-btn ms-2"><i class="fas fa-trash-alt"></i></button>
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
        var questionItemsContainer = document.getElementById('multipleChoiceForm');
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
                            <input type="radio" name="correct_option[${newQuestionIndex}]" value="0" class="ms-2">
                            <button type="button" class="btn btn-danger delete-option-btn ms-2"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                    <div class="option-item mb-3">
                        <label for="question${newQuestionIndex + 1}_option_1">Option B:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="options[${newQuestionIndex}][]" value="">
                            <input type="radio" name="correct_option[${newQuestionIndex}]" value="1" class="ms-2">
                            <button type="button" class="btn btn-danger delete-option-btn ms-2"><i class="fas fa-trash-alt"></i></button>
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
                    <input type="radio" name="correct_option[${questionIndex}]" value="${optionIndex}" class="ms-2">
                    <button type="button" class="btn btn-danger delete-option-btn ms-2"><i class="fas fa-trash-alt"></i></button>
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
                var optionRadio = optionItem.querySelector('input[type="radio"]');
                optionLabel.setAttribute('for', 'option_' + questionIndex + '_' + optionIndex);
                optionInput.setAttribute('name', 'options[' + questionIndex + '][]');
                optionRadio.setAttribute('name', 'correct_option[' + questionIndex + ']');
                optionRadio.setAttribute('value', optionIndex);
            });
        });
    }

    // Form validation
    document.getElementById('quizForm').addEventListener('submit', function(event) {
        var isValid = true;
        var questions = document.querySelectorAll('.question-item textarea');
        var points = document.querySelectorAll('.question-item input[type="number"]');
        var options = document.querySelectorAll('.options-container input[type="text"]');

        questions.forEach(function(question) {
            if (question.value.trim() === '') {
                isValid = false;
                question.classList.add('is-invalid');
            } else {
                question.classList.remove('is-invalid');
            }
        });

        points.forEach(function(point) {
            if (point.value.trim() === '' || point.value <= 0) {
                isValid = false;
                point.classList.add('is-invalid');
            } else {
                point.classList.remove('is-invalid');
            }
        });

        options.forEach(function(option) {
            if (option.value.trim() === '') {
                isValid = false;
                option.classList.add('is-invalid');
            } else {
                option.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            event.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Please fill in all required fields',
                showConfirmButton: false,
                timer: 1500
            });
        }
    });
</script>

<style>
    .card {
        border-radius: 15px;
        background-color: #f8f9fa;
    }

    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .card-body {
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;
    }

    .btn-secondary, .btn-primary, .btn-danger {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn-secondary:hover, .btn-primary:hover, .btn-danger:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .option-item .input-group {
        display: flex;
        align-items: center;
    }

    .option-item .input-group .form-control {
        flex: 1;
    }

    .input-group .btn {
        margin-left: 5px;
    }

    .input-group input[type="radio"] {
        margin-left: 10px;
    }

    .is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
    }
</style>
@endsection
