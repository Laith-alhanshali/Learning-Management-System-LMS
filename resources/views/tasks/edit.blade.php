@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Edit Task</h2>
        <form action="{{ route('tasks.update', ['task' => $task->id]) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Task name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $task->name) }}">
                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="editor_description" class="form-label">Task Description</label>
                <x-forms.tinymce-editor name="editor_description" :content="old('editor_description', $task->description ?? '')" />
                @error('editor_description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="points" class="form-label">Points</label>
                <input type="number" class="form-control @error('points') is-invalid @enderror" id="points" name="points" value="{{ old('points', $task->points) }}">
                @error('points')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deadline" class="form-label">Deadline</label>
                <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline') ? \Carbon\Carbon::parse(old('deadline'))->format('Y-m-d\TH:i') : ($task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('Y-m-d\TH:i') : '') }}">
                @error('deadline')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update Task</button>
                <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-dark">Back to task</a>
            </div>

        </form>
    </div>
</div>
@endsection