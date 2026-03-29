@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="container-fluid">
        <!-- Content here -->
        <div class="row my-4">
            <div class="col-md-4">
                <img src="{{ $subject->image_url ? $subject->image_url : 'https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg' }}" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-8">
                <h1 class="display-4 text-primary">{{ $subject->name }}</h1>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong class="text-secondary">Code:</strong> {{ $subject->subject_code }}
                    </li>
                    <li class="mb-2">
                        <strong class="text-secondary">Credit:</strong> {{ $subject->credit_value }}
                    </li>
                    <li class="mb-2">
                        <strong class="text-secondary">Date of creation:</strong> {{ $subject->created_at->format('M d, Y') }}
                    </li>
                    <li>
                        <strong class="text-secondary">Last modification:</strong> {{ $subject->updated_at->diffForHumans() }}
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-4 d-flex">
            @if (Auth::user()->is_teacher && Auth::user()->id === $subject->teacher->id)
            <a href="{{ route('subjects.edit', ['subject' => $subject->id]) }}" class="btn btn-info btn-lg mr-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('subjects.destroy', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger btn-lg">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
            </form>
            @elseif (!Auth::user()->is_teacher)
            @if (Auth::user()->subjects->contains($subject))
            <form action="{{ route('subjects.drop', ['subject' => $subject->id]) }}" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to drop this subject?');">
                @csrf
                <button type="submit" class="btn btn-danger mr-2">
                    <i class="fas fa-minus-circle"></i> Drop Subject
                </button>
            </form>
            @else
            <form action="{{ route('subjects.register') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                <button type="submit" class="btn btn-outline-success mr-2">
                    <i class="fas fa-plus-circle"></i> Register
                </button>
            </form>
            @endif
            @endif
        </div>

        <div class="row mt-4">
            <div class="col">
                <div class="bg-light p-4 rounded shadow-sm border border-primary">
                    <h2 class="h4 mb-3 text-primary">Subject Description</h2>
                    <p class="lead" style="white-space: pre-line;">{!! $subject->description !!}</p>
                </div>
            </div>
        </div>

        <div class="mt-4">
            @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))
            <div class="tasks-list-container bg-light p-4 rounded shadow-sm border border-primary">
                <h2 class="h4 mb-3 text-primary">Tasks</h2>
                <div class="list-group">
                    @foreach($subject->tasks as $task)
                    <div class="list-group-item list-group-item-action rounded shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Task: {{ $task->name }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $task->points }} Points</span>
                        </div>
                        <p class="mb-0">{!! $task->description !!}</p>
                        <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-primary btn-sm mt-2">Open</a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2500
        });
        @endif
    });
</script>
<style>
    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        transition: background-color 0.3s, border-color 0.3s;
    }

    .btn-info:hover {
        background-color: #138496;
        border-color: #117a8b;
    }

    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        transition: background-color 0.3s, border-color 0.3s;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    .btn-outline-success {
        color: #28a745;
        border-color: #28a745;
        transition: color 0.3s, border-color 0.3s;
    }

    .btn-outline-success:hover {
        color: #218838;
        border-color: #1e7e34;
    }

    .rounded {
        border-radius: 15px !important;
    }

    .shadow {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08) !important;
    }

    .shadow-sm {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.08) !important;
    }

    .list-group-item {
        transition: transform 0.2s;
    }

    .list-group-item:hover {
        transform: scale(1.02);
    }

    .main-content {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
