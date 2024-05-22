@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg rounded p-4">
                <div class="card-header bg-primary text-white">
                    <h2 class="mb-0">Submission Details</h2>
                </div>

                <div class="card-body">
                    <div class="mb-4">
                        <h4 class="mb-2">Submitter:</h4>
                        <p class="lead">{{ $submission->user->name }}</p>
                    </div>
                    <div class="mb-4">
                        <h4 class="mb-2">Submission Date:</h4>
                        <p class="lead">{{ $submission->submission_date }}</p>
                    </div>

                    <hr>

                    <h3 class="mb-4">Essay Answers:</h3>
                    @foreach ($questions as $question)
                        @if ($question->quiz->type === 'essay')
                            <div class="mb-4">
                                <h4 class="mb-2">{!! $question->question !!}</h4>
                                @if(isset($submission->students_answers))
                                    @php
                                        $answers = json_decode($submission->students_answers, true);
                                    @endphp
                                    @if(isset($answers[$question->id]))
                                        <p class="lead">{!! $answers[$question->id] !!}</p>
                                    @endif
                                @endif
                            </div>
                        @endif
                    @endforeach

                    <hr>

                    <div class="mb-4">
                        <h3 class="mb-2">Grade:</h3>
                        <p class="lead">{{ $submission->grade }}</p>
                    </div>
                    <button type="button" class="btn btn-primary" id="editGradeBtn">Edit Grade</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Grade Modal -->
<div class="modal fade" id="editGradeModal" tabindex="-1" role="dialog" aria-labelledby="editGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editGradeModalLabel">Edit Grade</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editGradeForm">
                    @csrf
                    <div class="form-group">
                        <label for="newGrade">New Grade:</label>
                        <input type="number" class="form-control" id="newGrade" name="newGrade" value="{{ $submission->grade }}">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveGradeBtn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Handle edit grade button click
        $('#editGradeBtn').click(function() {
            // Show SweetAlert modal for editing grade
            Swal.fire({
                title: 'Edit Grade',
                input: 'number',
                inputValue: '{{ $submission->grade }}',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                confirmButtonText: 'Save',
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: (newGrade) => {
                    // Send an AJAX request to update the grade
                    return $.ajax({
                        url: '{{ route("quizzes.updateGrade", ["subject" => $subject->id, "quiz" => $quiz->id, "userId" => $submission->user_id]) }}',
                        type: 'PUT',
                        data: {
                            grade: newGrade,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            // Reload the page to update the displayed grade 
                            location.reload();
                        },
                        error: function(xhr) {
                            // Handle errors
                            console.error("Error updating grade:", xhr.responseText);
                        }
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });
    });
</script>
@endsection
