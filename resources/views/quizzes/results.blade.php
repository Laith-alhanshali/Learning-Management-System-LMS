@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Quiz Results: {{ $quiz->title }}</h4>
                </div>

                <div class="card-body">
                    <div class="grade">
                        <h5>Your Grade: {{ $grade }}</h5>
                    </div>

                    <ul class="list-group">
                        @foreach ($questions as $question)
                        <li class="list-group-item">
                            @if ($question->quiz->type === 'essay')
                            <div class="question">
                                <h5>{!! $question->question !!}</h5>
                                <p class="mb-0">Answer: {!! $selectedAnswers[$question->id] ?? '' !!}</p>
                            </div>
                            @else
                            <div class="question">
                                <h5>{{ $question->question }}</h5>
                                <ul class="options">
                                    @foreach ($question->options as $option)
                                    <li>
                                        <input type="{{ $question->quiz->type === 'multiple_choice' ? 'radio' : 'checkbox' }}" disabled {{ isset($selectedAnswers[$question->id]) && (is_array($selectedAnswers[$question->id]) && in_array($option->id, $selectedAnswers[$question->id])) ? 'checked' : '' }}>
                                        <label>{{ $option->text }}</label>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('subjects.quizzes.index', ['subject' => $subject->id]) }}" class="btn btn-secondary mt-3">Back To Quizzes</a>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .card {
        border-radius: 15px;
    }

    .card-header {
        border-bottom: none;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .card-body {
        padding: 30px;
    }

    .grade h5 {
        font-weight: bold;
        margin-bottom: 20px;
    }

    .question {
        margin-bottom: 20px;
    }

    .question h5 {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .options {
        list-style: none;
        padding-left: 0;
    }

    .options li {
        margin-bottom: 10px;
    }

    input[type="radio"],
    input[type="checkbox"] {
        margin-right: 10px;
    }

    label {
        font-size: 16px;
    }
</style>
@endsection
