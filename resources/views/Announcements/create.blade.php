@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">New Announcement</h2>
        <form action="{{ route('subjects.announcements.store', ['subject' => $subject->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Announcement Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Announcement Content</label>
                <x-forms.tinymce-editor name="content" :content="old('content')" />
                @error('content')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Add New Announcement</button>
                <a href="{{ route('subjects.show', ['subject' => $subject->id]) }}" class="btn btn-dark">Back to Subject</a>
            </div>

        </form>
    </div>
</div>

@endsection