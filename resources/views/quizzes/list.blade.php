@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-5">
        @if (Auth::user()->is_teacher && Auth::user()->id === $subject->teacher->id)
        <a href="{{ route('subjects.quizzes.create', ['subject' => $subject]) }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus"></i> Create Quiz
        </a>
        @endif
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg quiz-card">
                <div class="card-header bg-primary text-white">Quizzes</div>

                <div class="card-body">
                    @if ($quizzes->isEmpty())
                    <div class="text-center text-muted">No quizzes available.</div>
                    @else
                    @foreach ($quizzes->unique('title') as $quiz)
                    @if ($quiz->questions->isNotEmpty())
                    <div class="mb-4">
                        <div class="card shadow-sm quiz-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ $quiz->title }}</h5>
                                <span class="badge badge-primary badge-pill">{{ $quizzes->where('title', $quiz->title)->count() }} Quizzes</span>
                            </div>
                            <div class="card-body">
                                <p><strong>Deadline:</strong> {{ $quiz->quiz_deadline }}</p>
                                <p><strong>Quiz Time Limit:</strong> {{ $quiz->quiz_time }} minutes</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    @if (Auth::user()->is_teacher)
                                    <a href="{{ route('quizzes.show', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary quiz-btn">View Quiz</a>
                                    @else
                                    <a href="{{ route('quizzes.show', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary quiz-btn">Start Quiz</a>
                                    @endif
                                    @if (Auth::user()->is_teacher)
                                    <a href="{{ route('quizzes.viewSubmissions', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-secondary quiz-btn">View Submissions</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .quiz-card {
        border-radius: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .quiz-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .badge {
        font-size: 1rem;
    }

    .card-body {
        padding: 1.5rem;
    }

    .btn-primary,
    .btn-secondary {
        transition: transform 0.3s;
    }

    .btn-primary:hover,
    .btn-secondary:hover {
        transform: translateY(-3px);
    }

    .create-quiz-btn:hover {
        transform: translateY(-3px);
    }
</style>
@endsection
