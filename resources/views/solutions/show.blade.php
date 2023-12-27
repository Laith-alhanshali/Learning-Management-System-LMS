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
            @if ($solution->file_path)
            <a href="{{ asset('storage/' . $solution->file_path) }}" class="btn btn-info" id="downloadLink">Download Solution</a>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('downloadLink').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default behavior of the link

        // Trigger the download
        var fileUrl = this.href;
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
</script>

@endsection