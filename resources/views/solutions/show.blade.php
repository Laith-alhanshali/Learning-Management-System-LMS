@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Solution Details</h5>
                <p><strong>Description:</strong> {{ $solution->description }}</p>
                <p><strong>Submitter Name:</strong> {{ $solution->submitter_name }}</p>
                <p><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</p>
                <p><strong>Submission Date:</strong> {{ $solution->submission_date }}</p>
                <p><strong>Evaluation points:</strong> {{ $solution->evaluation_points }}</p>
                <p><strong>File Path:</strong> {{ $solution->file_path }}</p> <!-- Display file path for testing -->
                <!-- ... Other details ... -->

                <!-- Back Button -->
                <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-secondary">Back to Task</a>
                <form action="{{ route('solutions.upload', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label for="file">Upload Solution:</label>
                    <input type="file" name="file" id="file" accept=".pdf, .doc, .docx">
                    <button type="submit" class="btn btn-success">Upload Solution</button>
                </form>
                <!-- Download Solution Button -->
                @if ($solution->file_path)
                    <a href="{{ asset('storage/' . $solution->file_path) }}" class="btn btn-info" download>Download Solution</a>
                @endif
            </div>
        </div>
    </div>

    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        // Handle the response from the upload form
        @if(session('message'))
            Swal.fire({
                icon: 'success',
                title: '{{ session('message') }}',
                showConfirmButton: false,
                timer: 1500
            });
        @endif

    function downloadSolution(fileUrl) {
            fetch(fileUrl)
                .then(response => {
                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'File downloaded successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error downloading file. Please try again.',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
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
        }
    </script>
@endsection
