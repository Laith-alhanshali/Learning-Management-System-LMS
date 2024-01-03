@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Solution Details</h2>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Description:</strong> {{ $solution->description }}</li>
                <li class="list-group-item"><strong>Submitter Name:</strong> {{ $solution->submitter_name }}</li>
                <li class="list-group-item"><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</li>
                <li class="list-group-item"><strong>Submission Date:</strong> {{ $solution->submission_date ? \Carbon\Carbon::parse($solution->submission_date)->format('Y-m-d H:i') : 'Not available' }}</li>
                @if ($solution->evaluation_points)
                    <li class="list-group-item"><strong>Evaluation points:</strong> {{ $solution->evaluation_points }}</li>
                @endif
                @if ($solution->file_path)
                    <li class="list-group-item"><strong>Uploaded File:</strong> {{ $solution->file_path }}</li> <!-- Display file path for testing -->
                @endif
            </ul>

            <!-- Back Button -->
            <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-secondary mt-3">Back to Task</a>
            @if ($solution->file_path)
                <a href="#" class="btn btn-info mt-3" id="downloadLink">Download Solution</a>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('downloadLink').addEventListener('click', function (event) {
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
                setTimeout(function () {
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
