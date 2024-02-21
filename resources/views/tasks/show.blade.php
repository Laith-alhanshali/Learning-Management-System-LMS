@extends('layouts.subject-layout')

@section('page')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">{{ $task->name }}</h2>
            <p class="card-text">{!! $task->description !!}</p>
            <p class="card-text"><strong>Points:</strong> {{ $task->points }}</p>
            <!-- Deadline -->
            <p class="card-text"><strong>Deadline:</strong> {{ $task->deadline ? $task->deadline : 'Not set' }}</p>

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
                    <!-- Update the line in the view -->
                    @if ($task->solutions()->where('user_id', Auth::id())->exists())
                    <form action="{{ route('subjects.tasks.solutions.update', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $task->solution->id]) }}" method="post" enctype="multipart/form-data">
                        @method('PUT')
                        @else
                        <form class="d-inline" action="{{ route('subjects.tasks.solutions.store', ['subject' => $task->subject->id, 'task' => $task->id]) }}" method="post" enctype="multipart/form-data">
                            @endif
                            @csrf
                            <div class="mb-3">
                                <label for="comment">Comment:</label>
                                <textarea class="form-control" id="comment" name="comment" rows="3">{{ $task->solution->comment ?? '' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="file">Upload Solution:</label>
                                <input type="file" name="file" id="file" accept=".pdf, .doc, .docx, .zip, .rar">
                            </div>
                            <button type="submit" class="btn btn-success">{{ $task->solution? 'Resubmit Solution' : 'Upload Solution' }}</button>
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
                        @if (Auth::user()->is_teacher)
                        <div class="border p-3 mt-4">
                            @foreach ($task->solutions as $solution)
                            <div class="card mb-3 list-group-item-action rounded shadow-sm mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">{!! $solution->description !!}</h5>
                                    <p class="card-text"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                                    {{-- Evaluation Points (if available) --}}
                                    @if ($solution->evaluation_points !== null)
                                    <p class="card-text"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                                    @endif

                                    {{-- Solution Details Button --}}
                                    <a href="{{ route('solutions.show', ['solution' => $solution->id]) }}" class="btn btn-primary">Solution Details</a>

                                    {{-- Evaluate Button (visible only for teachers) --}}
                                    @if (Auth::user()->is_teacher && $solution->evaluation_points === null)
                                    <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning">Evaluate</a>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Back to Subject Button -->
                        <a href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark">Back to Subject</a>
        </div>
    </div>
</div>

<style>
    /* Add this CSS to your existing styles */
    .list-group-item-action {
        transition: background-color 0.3s ease;
    }

    .list-group-item-action:hover {
        background-color: rgba(0, 0, 0, 0.1);
        /* Adjust the alpha value as needed */
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    // Handle the response from the upload form
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ session('
        success ') }}',
        showConfirmButton: false,
        timer: 1500
    });
    @endif
</script>
@endsection