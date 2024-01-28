<!-- tasks.blade.php -->

@extends('layouts.main')
@section('content')
<div class="d-flex">
    @include('layouts.side-navbar')
    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container-fluid py-5">
            <div class="d-flex align-items-center justify-content-start mb-3">
                <button type="button" id="courseMenuToggle" class="btn btn-outline-primary toggle-btn mr-3">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="subject-header">
                    {{$subject->created_at->format('Y-m-d')}} - {{ $subject->subject_code }} - {{ $subject->name }}
                </span>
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
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('courseMenuToggle').addEventListener('click', function() {
        document.getElementById('sideNav').classList.toggle('active');
    });
</script>
@endsection