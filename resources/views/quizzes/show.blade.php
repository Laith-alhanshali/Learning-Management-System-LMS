@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        @if(Auth::user()->is_teacher)
        <div class="mb-3">
            <a href="{{ route('quizzes.edit', ['subject' => $subject->id, 'quiz' => $quiz->id]) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Quiz
            </a>
        </div>
        @endif
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">Quiz: {{ $quiz->title }}</div>

                <div class="card-body">
                    <p>Quiz Deadline: {{ $quiz->quiz_deadline }}</p>
                    @if (strtotime($quiz->quiz_deadline) < strtotime(now()))
                    <div class="alert alert-danger" role="alert">
                        The deadline for this quiz has passed.
                    </div>
                    @endif

                    @if (!Auth::user()->is_teacher)
                    @if (strtotime($quiz->quiz_deadline) > strtotime(now()))
                    <div id="timer-container" style="display: none;"></div>
                    @endif
                    @endif

                    @if (!Auth::user()->is_teacher && $quiz->isSubmittedBy(Auth::user()->id))
                    <div class="alert alert-warning" role="alert">
                        You have already submitted this quiz.
                    </div>
                    @endif

                    <form id="quiz-form" action="{{ route('quizzes.submit', ['subject' => $subject->id, 'quiz' => $quiz->id]) }}" method="post">
                        @csrf
                        <ul class="list-group">
                            @foreach ($questions as $question)
                            <li class="list-group-item">
                                <div class="question-container">
                                    <div class="question-status">
                                        @if ($question->options->isNotEmpty())
                                        @php
                                        $option = $question->options->first(); // Get the first option
                                        @endphp
                                        <span class="points">Grade:{{ $option->points }}</span>
                                        @endif
                                    </div>
                                    <div class="question-content">
                                        @if (!Auth::user()->is_teacher)
                                        @if ($question->quiz->type === 'select_correct')
                                        <div class="options">
                                            <h5 class="question">{{ $question->question }}</h5>
                                            @foreach ($question->options as $option)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="answers[{{ $question->id }}][]" id="option{{ $option->id }}" value="{{ $option->id }}">
                                                <label class="form-check-label" for="option{{ $option->id }}">{{ $option->text }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                        @elseif ($question->quiz->type === 'multiple_choice')
                                        <div class="options">
                                            <h5 class="question">{{ $question->question }}</h5>
                                            @foreach ($question->options as $option)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" id="option{{ $option->id }}" value="{{ $option->id }}">
                                                <label class="form-check-label" for="option{{ $option->id }}">{{ $option->text }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <h5 class="question">{!! $question->question !!}</h5>
                                        <label for="answer{{ $question->id }}" class="essay-label">Essay Answer:</label>
                                        <textarea class="form-control tinymce-editor essay-answer" id="answer{{ $question->id }}" name="answers[{{ $question->id }}]" rows="5"></textarea>
                                        @endif
                                        @else
                                        @if ($question->quiz->type === 'essay')
                                        <h5 class="question">{!! $question->question !!}</h5>
                                        <p class="text-muted">Essay Question (No Input)</p>
                                        @else
                                        <h5 class="question">{!! $question->question !!}</h5>
                                        <div class="options">
                                            @foreach ($question->options as $option)
                                            <div class="form-check">
                                                <input class="form-check-input" type="{{ ($question->quiz->type === 'select_correct') ? 'checkbox' : 'radio' }}" disabled @if (isset($correctOptions[$question->id]) && in_array($option->id, $correctOptions[$question->id]))
                                                style="background-color: #f0f8ff;" <!-- Apply custom styling for correct options -->
                                                @endif
                                                >
                                                <label class="form-check-label" for="option{{ $option->id }}">{{ $option->text }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                        @endif
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @if (!Auth::user()->is_teacher)
                        @if (strtotime($quiz->quiz_deadline) > strtotime(now()))
                        <button type="submit" id="submit-btn" class="btn btn-primary mt-3" disabled>Submit Quiz</button>
                        @endif
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

@php
$quizDeadline = strtotime($quiz->quiz_deadline);
$now = strtotime(now());
$quizStartTime = strtotime($quiz->quiz_start_time);
$quizEndTime = $quizStartTime + ($quiz->quiz_time * 60); // Convert minutes to seconds
@endphp

@if (!Auth::user()->is_teacher && (!$quiz->isSubmittedBy(Auth::user()->id)) && (strtotime($quiz->quiz_deadline) > strtotime(now())))
<script>
    const quizEndTime = {{ $quizEndTime }} * 1000; // Convert to milliseconds
    let startTime = new Date().getTime(); // Start time when the quiz page loads

    function countdownTimer() {
        const now = new Date().getTime();
        const timeLeft = quizEndTime - now;

        if (timeLeft <= 0) {
            document.getElementById('quiz-form').submit();
        } else {
            const minutes = Math.floor((timeLeft / (1000 * 60)) % 60); // Correctly calculate minutes
            const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
            document.getElementById('timer-container').innerHTML = `<div class="alert alert-warning" role="alert">Time Left: ${minutes}m ${seconds}s</div>`;
            document.getElementById('timer-container').style.display = 'block'; // Ensure the timer is displayed

            setTimeout(countdownTimer, 1000);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        countdownTimer(); // Start the countdown when the page loads

        // Check if at least one question is answered before enabling the submit button
        document.addEventListener('change', function(event) {
            const checkedInputs = document.querySelectorAll('input:checked');
            const submitBtn = document.getElementById('submit-btn');
            if (checkedInputs.length > 0) {
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
            }
        });
    });
</script>
@endif

<script src="https://cdn.tiny.cloud/1/x279vwxc4onreg9yjnmsaw821m95446pnyin8fwqz27qi5ky/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '.tinymce-editor',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright justify | outdent indent | numlist bullist | forecolor backcolor | link image | removeformat | code | subscript superscript | mathsymbol formula | media table | searchreplace | visualblocks code fullscreen insertdatetime | wordcount',
        height: 400,
        content_css: '//www.tiny.cloud/css/codepen.min.css',
    });
</script>

<style>
    .question-container {
        margin-bottom: 20px;
        position: relative;
        background-color: #f9f9f9;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    .question-content {
        padding: 10px;
    }

    .question {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .options {
        padding-left: 20px;
    }

    .essay-label {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .essay-answer {
        resize: none;
    }

    .question-status {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .answered {
        color: green;
    }

    .not-answered {
        color: red;
    }

    .points {
        font-weight: bold;
    }
</style>
@endsection
