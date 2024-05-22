@extends('layouts.subject-layout')

@section('page')

<div class="container py-5">
    <div class="card shadow-lg p-4 new-task-card">
        <h2 class="card-title mb-4 text-center">New Task</h2>
        <form action="{{ route('subjects.tasks.store', ['subject' => $subject->id]) }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Task name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Task description</label>
                <x-forms.tinymce-editor name="description" :content="old('description')" />
                @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="points" class="form-label">Points</label>
                <input type="number" class="form-control @error('points') is-invalid @enderror" id="points" name="points" value="{{ old('points') }}">
                @error('points')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deadline" class="form-label">Deadline</label>
                <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline') ? \Carbon\Carbon::parse(old('deadline'))->format('Y-m-d\TH:i') : '' }}">
                @error('deadline')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary btn-lg me-2">Add new Task</button>
                <a href="/subjects/{{$subject['id']}}" class="btn btn-dark btn-lg">Back to subject</a>
            </div>
        </form>
    </div>
</div>

<style>
    .new-task-card {
        border-radius: 15px;
        background: #f8f9fa;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .new-task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }

    .form-control:focus {
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 5px 15px rgba(0, 123, 255, 0.5);
    }

    .btn-dark {
        background-color: #343a40;
        border-color: #343a40;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-dark:hover {
        background-color: #23272b;
        box-shadow: 0 5px 15px rgba(52, 58, 64, 0.5);
    }

    .invalid-feedback {
        color: #dc3545;
        font-weight: bold;
    }
</style>
@endsection
