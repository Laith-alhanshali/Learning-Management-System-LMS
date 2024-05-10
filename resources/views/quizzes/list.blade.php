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
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">Quizzes</div>

                <div class="card-body">
                    @if ($quizzes->isEmpty())
                    <div class="text-center text-muted">No quizzes available.</div>
                    @else
                    @foreach ($quizzes->unique('title') as $quiz)
                    @if ($quiz->questions->isNotEmpty())
                    <div class="mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ $quiz->title }}</h5>
                                <span class="badge badge-primary badge-pill">{{ $quizzes->where('title', $quiz->title)->count() }} Quizzes</span>
                            </div>
                            <div class="card-body">
                                <p><strong>Deadline:</strong> {{ $quiz->quiz_deadline }}</p>
                                <p><strong>Quiz Time Limit:</strong> {{ $quiz->quiz_time }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    @if (Auth::user()->is_teacher)
                                    <a href="{{ route('quizzes.show', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary">View Quiz</a>
                                    @else
                                    <a href="{{ route('quizzes.show', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary">Start Quiz</a>
                                    @endif
                                    @if (Auth::user()->is_teacher)
                                    <a href="{{ route('quizzes.viewSubmissions', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary">View Submissions</a>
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
@endsection