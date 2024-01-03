@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">{{ $task->name }}</h2>
            <p class="card-text">{{ $task->description }}</p>
            <p class="card-text"><strong>Points:</strong> {{ $task->points }}</p>
            <!-- Deadline -->
            <p class="card-text"><strong>Deadline:</strong> {{ $task->deadline ? $task->deadline : 'Not set' }}</p>

            <!-- Back to Subject Button -->
            <a href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark">Back to Subject</a>

            {{-- Edit Button (visible only for teachers) --}}
            @if (Auth::user()->is_teacher)
                @if (now() < $task->deadline)
                    <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning">Edit</a>
                @else
                    <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning">Extend Deadline</a>
                @endif
            @endif

            {{-- Upload Solution Form (visible only for students and if the deadline is not expired) --}}
            @if (!Auth::user()->is_teacher && now() < $task->deadline)
            <form action="{{ route('subjects.tasks.solutions.store', ['subject' => $task->subject->id, 'task' => $task->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="comment">Comment:</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file">Upload Solution:</label>
                    <input type="file" name="file" id="file" accept=".pdf, .doc, .docx, .zip, .rar">
                </div>
                <button type="submit" class="btn btn-success">Upload Solution</button>
                <input type="hidden" name="submission_date" value="{{ now() }}">
            </form>
            @else
            @if (now() > $task->deadline)
                <div class="alert alert-danger mt-3" role="alert">
                    The deadline for this task has expired.
                </div>
            @endif
            @endif

            {{-- Solutions Section (visible for both teachers and students) --}}
            <div class="border p-3 mt-4">
                @foreach ($task->solutions as $solution)
                {{-- Check if the user is not a teacher and solution submitter_email matches the logged-in user's email --}}
                @if (!Auth::user()->is_teacher && $solution->submitter_email === Auth::user()->email)
                {{-- Solution Card --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $solution->description }}</h5>
                        <p class="card-text"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                        {{-- Evaluation Points (if available) --}}
                        @if ($solution->evaluation_points !== null)
                        <p class="card-text"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                        @endif

                        {{-- Solution Details Button --}}
                        <a href="{{ route('subjects.tasks.solutions.show', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-primary">Solution Details</a>

                        {{-- Evaluate Button (visible only for teachers) --}}
                        @if (Auth::user()->is_teacher && $solution->evaluation_points === null)
                        <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning">Evaluate</a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Check if the user is a teacher --}}
                @if (Auth::user()->is_teacher)
                {{-- Solution Card --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $solution->description }}</h5>
                        <p class="card-text"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                        {{-- Evaluation Points (if available) --}}
                        @if ($solution->evaluation_points !== null)
                        <p class="card-text"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                        @endif

                        {{-- Solution Details Button --}}
                        <a href="{{ route('subjects.tasks.solutions.show', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-primary">Solution Details</a>

                        {{-- Evaluate Button (visible only for teachers) --}}
                        @if (Auth::user()->is_teacher && $solution->evaluation_points === null)
                        <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning">Evaluate</a>
                        @endif
                    </div>
                </div>
                @endif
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