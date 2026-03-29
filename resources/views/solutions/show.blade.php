@extends('layouts.subject-layout')

@section('page')
<div class="container mt-4">
    <div class="card shadow-lg p-4 rounded-3d">
        <div class="card-body">
            <h2 class="card-title mb-4">Solution Details</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Description:</strong> {{ $solution->description }}</li>
                <li class="list-group-item"><strong>Submitter Name:</strong> {{ $solution->submitter_name }}</li>
                <li class="list-group-item"><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</li>
                <li class="list-group-item"><strong>Submission Date:</strong> {{ $solution->submission_date ? \Carbon\Carbon::parse($solution->submission_date)->format('Y-m-d H:i') : 'Not available' }}</li>
                @if ($solution->evaluation_points !== null)
                    <li class="list-group-item"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</li>
                @endif
                @if ($solution->file_path)
                    <li class="list-group-item"><strong>Uploaded File:</strong> {{ $solution->file_name }}</li>
                @endif
            </ul>

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-secondary me-2">Back to Task</a>
                @if ($solution->file_path)
                    <a href="#" class="btn btn-info me-2" id="downloadLink">Download Solution</a>
                @endif
                @if (Auth::user()->is_teacher)
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modifyGradeModal">Modify Grade</button>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modifyGradeModal" tabindex="-1" aria-labelledby="modifyGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-3d">
            <div class="modal-header">
                <h5 class="modal-title" id="modifyGradeModalLabel">Modify Grade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="modifyGradeForm" action="{{ route('solutions.update', ['solution' => $solution->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="evaluation_points" class="form-label">Current Grade:</label>
                        <input type="text" class="form-control" value="{{ $solution->evaluation_points }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="new_evaluation_points" class="form-label">New Grade:</label>
                        <input type="number" class="form-control" id="new_evaluation_points" name="evaluation_points" value="{{ $solution->evaluation_points }}" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('downloadLink').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default behavior of the link

        // Trigger the download
        var fileUrl = "{{ asset('storage/' . $solution->file_path) }}";
        fetch(fileUrl)
            .then(response => {
                if (response.ok) {
                    return response.blob(); // Convert the response to a Blob
                } else {
                    throw new Error('Error downloading file.');
                }
            })
            .then(blob => {
                // Create a download link
                var downloadLink = document.createElement('a');
                downloadLink.href = URL.createObjectURL(blob);
                downloadLink.download = 'solution_file'; // You can set a default filename

                // Trigger the download
                downloadLink.click();

                // Add a delay before showing the success popup
                setTimeout(function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'File downloaded successfully!',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }, 1000); // You can adjust the delay time (in milliseconds) as needed
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Unexpected error. Please try again.',
                    showConfirmButton: false,
                    timer: 1500
                });
            });
    });

    // Handle form submission
    document.getElementById('modifyGradeForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        // Submit the form via AJAX
        var formData = new FormData(this);
        fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // If the update is successful, close the modal and show a success message
                    var modifyGradeModal = bootstrap.Modal.getInstance(document.getElementById('modifyGradeModal'));
                    modifyGradeModal.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Grade modified successfully',
                    }).then((result) => {
                        // Reload the page after the modal is closed
                        location.reload();
                    });
                } else {
                    // If there's an error, show an error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Unexpected error. Please try again.',
                });
            });
    });
</script>
<script>
    // Handle the response from the upload form
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2500
    });
    @endif
</script>
<style>
    .rounded-3d {
        border-radius: 15px;
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
    }

    .rounded-3d:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
    }

    .btn-info:hover {
        background-color: #117a8b;
        border-color: #117a8b;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #545b62;
    }

    .btn-close {
        outline: none;
    }

    .list-group-item {
        border-radius: 10px;
        background: #f8f9fa;
    }

    .card {
        border: none;
    }

    .modal-content {
        border-radius: 15px;
    }

    .form-control {
        border-radius: 10px;
    }

    .form-label {
        font-weight: bold;
    }
</style>
@endsection
