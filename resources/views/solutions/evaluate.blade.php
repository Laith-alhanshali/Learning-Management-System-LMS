@extends('layouts.subject-layout')

@section('page')
<div class="container mt-4">
    <div class="card shadow-lg rounded-3d">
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

                <div class="mb-3">
                    <label for="evaluation_points" class="form-label">Evaluation Points:</label>
                    <input type="number" name="evaluation_points" class="form-control @error('evaluation_points') is-invalid @enderror" value="{{ $solution->evaluation_points }}" required>
                    @error('evaluation_points')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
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

<style>
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .list-group-item {
        border: none;
        background-color: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .btn-info:hover {
        background-color: #138496;
        border-color: #117a8b;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }

    .btn-dark {
        background-color: #343a40;
        border-color: #343a40;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .btn-dark:hover {
        background-color: #23272b;
        border-color: #1d2124;
    }

    .rounded-3d {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        transition: all 0.3s ease-in-out;
    }

    .rounded-3d:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
