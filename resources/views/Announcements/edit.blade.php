@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Edit Announcement</h2>
        <form action="{{ route('announcements.update', ['announcement' => $announcement->id]) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Announcement Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $announcement->title) }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Announcement Content</label>
                <x-forms.tinymce-editor name="content" :content="old('content', $announcement->content)" />
                @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update Announcement</button>
                <a href="{{ route('subjects.announcements.index', ['subject' => $announcement->subject_id]) }}" class="btn btn-dark">Back to Announcements</a>
            </div>
        </form>
    </div>
</div>

@endsection
