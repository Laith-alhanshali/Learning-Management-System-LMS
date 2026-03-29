@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4">Edit Task</h2>
        <form action="{{ route('tasks.update', ['task' => $task->id]) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Task name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $task->name) }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="points" class="form-label">Points</label>
                    <input type="number" class="form-control @error('points') is-invalid @enderror" id="points" name="points" value="{{ old('points', $task->points) }}">
                    @error('points')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="editor_description" class="form-label">Task Description</label>
                <x-forms.tinymce-editor name="editor_description" :content="old('editor_description', $task->description ?? '')" />
                @error('editor_description')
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

            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg">Update Task</button>
                <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-dark btn-lg">Back to Task</a>
            </div>

        </form>
    </div>
</div>

<style>
    .card {
        border-radius: 20px;
        background-color: #f8f9fa;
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
        transition: background-color 0.3s, border-color 0.3s;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .invalid-feedback {
        font-size: 0.875em;
    }
</style>
@endsection
