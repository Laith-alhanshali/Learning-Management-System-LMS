@extends('layouts.main')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $task->name }}</h5>
            <p class="card-text">{{ $task->description }}</p>
            <p class="card-text">Points: {{ $task->points }}</p>

            <!-- Add other task details as needed -->

            <a href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark">Back to Subject</a>
            <a href="{{ route( 'tasks.edit', ['task' => $task->id] ) }}" class="btn btn-warning">Edit</a>
            <p></p>
            <!-- Display solutions with borders -->
            <form action="{{ route('subjects.tasks.solutions.store', ['subject' => $task->subject->id, 'task' => $task->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="comment">Comment:</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file">Upload Solution:</label>
                    <input type="file" name="file" id="file" accept=".pdf, .doc, .docx">
                </div>
                <button type="submit" class="btn btn-success">Upload Solution</button>
            </form>
            <div class="border p-3 mb-3">
                @foreach ($task->solutions as $solution)
                <div class="mb-3">
                    <h6 class="mb-1">{{ $solution->description }}</h6>
                    <p class="mb-0"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                    @if ($solution->evaluation_points !== null)
                    <p class="mb-0"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                    @endif

                    <a href="{{ route('subjects.tasks.solutions.show', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-primary">Solution Details</a>

                    @if ($solution->evaluation_points === null)
                    <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning">Evaluate</a>
                    @endif
                </div>

                @endforeach
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    // Handle the response from the upload form
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
    });
    @endif
</script>
@endsection