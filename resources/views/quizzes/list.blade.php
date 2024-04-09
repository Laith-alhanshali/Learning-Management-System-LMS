@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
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
                                    <a href="{{ route('quizzes.show', ['subject' => $subject, 'quiz' => $quiz]) }}" class="btn btn-primary btn-sm">View Quiz</a>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                    @endif

                    <!-- "Create Quiz" button for teachers -->
                    @if (Auth::user()->is_teacher && Auth::user()->id === $subject->teacher->id)
                    <div class="text-center mt-4">
                        <a href="{{ route('subjects.quizzes.create', ['subject' => $subject]) }}" class="btn btn-success btn-lg">Create Quiz</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
