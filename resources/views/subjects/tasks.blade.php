<!-- tasks.blade.php -->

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
                <div class="list-group">
                    @foreach($subject->tasks as $task)
                    <div class="list-group-item list-group-item-action rounded shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Task: {{ $task->name }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $task->points }} Points</span>
                        </div>
                        <p class="mb-0">{{ $task->description }}</p>
                        <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-primary btn-sm mt-2">Open</a>
                        <form action="{{ route('tasks.destroy', ['task' => $task->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm mt-2">Delete</button>
                        </form>
                    </div>
                    @endforeach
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
@endsection
