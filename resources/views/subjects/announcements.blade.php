@extends('layouts.subject-layout')

@section('page')
<div class="d-flex">
    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container py-5">
            <div class="d-flex align-items-center justify-content-between mb-5">
                @if (Auth::user()->is_teacher)
                <a href="{{ route('subjects.announcements.create', ['subject' => $subject->id]) }}" class="btn btn-primary btn-lg mr-2">
                    <i class="fas fa-plus"></i> New Announcements
                </a>
                @endif
            </div>

            @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))
            @forelse($subject->announcements as $announcement)
            <div class="announcement-card mb-5 p-4 shadow-sm" style="border-left: 5px solid #007bff; background-color: #f8f9fa;">
                <h2 class="text-primary">{{ $announcement->title }}</h2>
                <p class="text-muted" style="font-size: 1.2rem;">{!! $announcement->content !!}</p>
                @if(auth()->user()->is_teacher)
                <a href="{{ route('announcements.edit', ['announcement' => $announcement->id]) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('announcements.destroy', ['announcement' => $announcement->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
                @endif
            </div>
            @empty
            <div class="text-center">
                <p class="text-muted">No announcements to show.</p>
            </div>
            @endforelse
            @else
            <div class="text-center">
                <p class="text-muted">You do not have access to this subject's announcements.</p>
            </div>
            @endif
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