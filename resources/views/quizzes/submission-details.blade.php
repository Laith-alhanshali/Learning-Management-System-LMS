@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">Submission Details</div>

                <div class="card-body">
                    <h5>Submitter: {{ $submission->user->name }}</h5>
                    <h5>Submission Date: {{ $submission->submission_date }}</h5>

                    <hr>

                    <h5>Answers:</h5>
                    @foreach ($questions as $question)
                        <p><strong>{{ $question->question }}</strong></p>
                        <ul>
                            @foreach ($submission->answers->where('question_id', $question->id) as $answer)
                                <li>{{ $answer->option->text }}</li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
