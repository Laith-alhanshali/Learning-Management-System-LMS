@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Quiz Results: {{ $quiz->title }}</h4>
                </div>

                <div class="card-body text-center">
                    <div class="grade mb-4">
                        <h5>Your Grade: {{ $grade }}</h5>
                    </div>
                    <div class="alert alert-warning" role="alert">
                        If the quiz has an essay question, please wait for the teacher to grade it.
                    </div>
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
        background-color: #007bff;
        color: white;
        padding: 20px;
    }

    .card-body {
        padding: 40px;
    }

    .grade h5 {
        font-weight: bold;
        font-size: 24px;
        margin-bottom: 20px;
        color: #28a745;
    }

    .alert {
        font-size: 16px;
        margin-bottom: 20px;
    }

    .btn {
        padding: 10px 20px;
        font-size: 16px;
    }
</style>
@endsection
