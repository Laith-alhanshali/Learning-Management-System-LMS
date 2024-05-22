@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4 rounded-3d">
        <h2 class="card-title mb-4 text-primary">Edit Announcement</h2>
        <form action="{{ route('announcements.update', ['announcement' => $announcement->id]) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="title" class="form-label">Announcement Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $announcement->title) }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="form-label">Announcement Content</label>
                <x-forms.tinymce-editor name="content" :content="old('content', $announcement->content)" />
                @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Update Announcement
                </button>
                <a href="{{ route('subjects.announcements.index', ['subject' => $announcement->subject_id]) }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Back to Announcements
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .card {
        border-radius: 15px;
        background-color: #f8f9fa;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s, border-color 0.3s;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s, transform 0.3s;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        transition: background-color 0.3s, transform 0.3s;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #4e555b;
        transform: translateY(-2px);
    }

    .rounded-3d {
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .invalid-feedback {
        font-size: 0.875em;
    }
</style>

@endsection
