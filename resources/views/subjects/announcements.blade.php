@extends('layouts.subject-layout')

@section('page')
<div class="d-flex">
    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container py-5">
            <div class="d-flex align-items-center justify-content-between mb-5">
                @if (Auth::user()->is_teacher)
                <a href="{{ route('subjects.announcements.create', ['subject' => $subject->id]) }}" class="btn btn-primary btn-lg mr-2">
                    <i class="fas fa-plus"></i> New Announcement
                </a>
                @endif
            </div>

            @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))
            @forelse($subject->announcements as $announcement)
            <div class="announcement-card mb-5 p-4 shadow-lg rounded-3d">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="text-primary mb-0">{{ $announcement->title }}</h2>
                    @if(auth()->user()->is_teacher)
                    <div>
                        <a href="{{ route('announcements.edit', ['announcement' => $announcement->id]) }}" class="btn btn-sm btn-outline-primary mr-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('announcements.destroy', ['announcement' => $announcement->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                <hr>
                <p class="text-muted" style="font-size: 1.2rem;">{!! $announcement->content !!}</p>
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

<style>
    .announcement-card {
        background-color: #ffffff;
        color: #343a40;
        border-left: 5px solid #007bff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        transform-style: preserve-3d;
    }

    .announcement-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-primary, .btn-outline-danger {
        transition: background-color 0.3s, color 0.3s;
    }

    .btn-outline-primary:hover {
        background-color: #007bff;
        color: #ffffff;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: #ffffff;
    }

    .rounded-3d {
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    hr {
        border-color: #dee2e6;
    }
</style>
@endsection
