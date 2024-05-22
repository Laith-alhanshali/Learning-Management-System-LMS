@extends('layouts.subject-layout')
@section('page')
<div class="d-flex">
    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container-fluid py-5">
            <div class="d-flex align-items-center justify-content-between mb-3">
                @if (Auth::user()->is_teacher)
                <a href="{{ route('subjects.tasks.create', ['subject' => $subject->id]) }}" class="btn btn-primary btn-lg mr-2">
                    <i class="fas fa-plus"></i> Create New Task
                </a>
                @endif
            </div>
            <div class="mt-4">
                @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))
                <div class="task-container p-4 bg-light rounded-3d shadow-lg">
                    <h3 class="mb-4">Tasks</h3>
                    <div class="list-group">
                        @foreach($subject->tasks as $task)
                        <div class="list-group-item list-group-item-action rounded shadow-sm mb-3 task-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Task: {{ $task->name }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $task->points }} Points</span>
                            </div>
                            <p class="mb-0">{{ $task->description }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-primary btn-sm">Open</a>
                                @if (Auth::user()->is_teacher)
                                <form action="{{ route('tasks.destroy', ['task' => $task->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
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
        timer: 2500
    });
    @endif
</script>

<style>
    .task-container {
        background: linear-gradient(135deg, #f9f9f9, #e0e0e0);
        border-radius: 20px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        padding: 20px;
        transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .task-container:hover {
        background: linear-gradient(135deg, #e0e0e0, #cfcfcf);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    .task-item {
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .task-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    .btn-danger .fas {
        color: #ffffff;
    }

    .rounded-3d {
        border-radius: 20px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        background-color: #ffffff;
    }
</style>
@endsection
