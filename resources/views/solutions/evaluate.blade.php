@extends('layouts.subject-layout')

@section('page')
<div class="container">
    <div class="card mt-4 shadow-lg">
        <div class="card-header bg-primary text-white">
            <h2 class="card-title mb-0">{{ $solution->description }}</h2>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Submitter:</strong> {{ $solution->submitter_name }}</li>
                        <li class="list-group-item"><strong>Submitter Email:</strong> {{ $solution->submitter_email }}</li>
                        <li class="list-group-item"><strong>Submission Date:</strong> {{ $solution->submission_date }}</li>
                    </ul>
                </div>
                <div class="col-md-6 d-flex justify-content-end align-items-center">
                    @if ($solution->file_path)
                        <a href="#" class="btn btn-info" id="downloadLink">Download Solution</a>
                    @endif
                </div>
            </div>
            <form method="post" action="{{ route('solutions.update', ['solution' => $solution->id]) }}">
                @csrf
                @method('PUT')

                <!-- Your form fields go here, for example: -->
                <div class="mb-3">
                    <label for="evaluation_points" class="form-label">Evaluation Points:</label>
                    <input type="number" name="evaluation_points" class="form-control" value="{{ $solution->evaluation_points }}" required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Submit Evaluation</button>
                    <a href="{{ route('tasks.show', ['task' => $solution->task_id]) }}" class="btn btn-dark">Back to Task</a>
                </div>
            </form>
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
</script>
@endsection
