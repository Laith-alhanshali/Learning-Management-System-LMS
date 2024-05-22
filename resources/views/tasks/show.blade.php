@extends('layouts.subject-layout')

@section('page')
<div class="container mt-4">
    <div class="card shadow-lg p-4 new-task-card">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">{{ $task->name }}</h2>
            <p class="card-text">{!! $task->description !!}</p>
            <p class="card-text"><strong>Points:</strong> {{ $task->points }}</p>
            <p class="card-text"><strong>Deadline:</strong> {{ $task->deadline ? $task->deadline : 'Not set' }}</p>

            @if (Auth::user()->is_teacher)
            @if (now() < $task->deadline)
            <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning btn-lg mb-3">
                <i class="fas fa-edit"></i> Edit
            </a>
            @else
            <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning btn-lg mb-3">
                <i class="fas fa-calendar-alt"></i> Extend Deadline
            </a>
            @endif
            @endif

            @if (!Auth::user()->is_teacher && now() < $task->deadline)
            @if ($task->solutions()->where('user_id', Auth::id())->exists())
            <form action="{{ route('subjects.tasks.solutions.update', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $task->solution->id]) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @else
                <form class="d-inline" action="{{ route('subjects.tasks.solutions.store', ['subject' => $task->subject->id, 'task' => $task->id]) }}" method="post" enctype="multipart/form-data">
                    @endif
                    @csrf
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment:</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3">{{ $task->solution->comment ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Upload Solution:</label>
                        <input type="file" name="file" id="file" class="form-control" accept=".pdf, .doc, .docx, .zip, .rar">
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">{{ $task->solution ? 'Resubmit Solution' : 'Upload Solution' }}</button>
                    <input type="hidden" name="submission_date" value="{{ now() }}">
                </form>
                @else
                @if (now() > $task->deadline)
                <div class="alert alert-danger mt-3" role="alert">
                    The deadline for this task has expired.
                </div>
                @endif
                @endif

                @if (Auth::user()->is_teacher)
                <div class="border p-3 mt-4">
                    <h4 class="mb-3">Submitted Solutions</h4>
                    @foreach ($task->solutions as $solution)
                    <div class="card mb-3 list-group-item-action rounded shadow-sm solution-item">
                        <div class="card-body">
                            <h5 class="card-title">{{ $solution->description }}</h5>
                            <p class="card-text"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                            @if ($solution->evaluation_points !== null)
                            <p class="card-text"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                            @endif

                            <a href="{{ route('solutions.show', ['solution' => $solution->id]) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-info-circle"></i> Solution Details
                            </a>

                            @if (Auth::user()->is_teacher && $solution->evaluation_points === null)
                            <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-check-circle"></i> Evaluate
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <a style="margin-bottom: 20px;" href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark btn-lg mt-4">
                    <i class="fas fa-arrow-left"></i> Back to Subject
                </a>
        </div>
    </div>
</div>

<style>
    .new-task-card {
        border-radius: 15px;
        background: #f8f9fa;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .new-task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }

    .form-control:focus {
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
    }

    .btn-primary, .btn-warning, .btn-success, .btn-dark {
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover, .btn-warning:hover, .btn-success:hover, .btn-dark:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .list-group-item-action {
        transition: background-color 0.3s ease;
    }

    .list-group-item-action:hover {
        background-color: rgba(0, 0, 0, 0.1);
    }

    .solution-item {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .solution-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .alert {
        border-radius: 10px;
    }
</style>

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
