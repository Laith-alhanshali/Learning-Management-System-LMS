@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">Submissions for {{ $quiz->title }}</div>

                <div class="card-body">
                    @if ($submissions->isEmpty())
                    <div class="text-center text-muted">No submissions available.</div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Submitter</th>
                                    <th>Submission Date</th>
                                    <th>Grade</th>
                                    <td>Actions</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->user->name }}</td>
                                    <td>{{ $submission->submission_date }}</td>
                                    <td>{{ $submission->grade }}</td>
                                    <td>
                                        <a href="{{ route('quizzes.viewSubmissionDetails', ['subject' => $subject, 'quiz' => $quiz, 'userId' => $submission->user_id]) }}" class="btn btn-primary">View Details</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
