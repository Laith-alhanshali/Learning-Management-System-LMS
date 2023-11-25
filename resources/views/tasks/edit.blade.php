@extends('layouts.main')

@section('content')

<div class="container py-3">
    <h2>Edit Task</h2>
    <form action="{{ route('tasks.update', ['task' => $task->id] ) }}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Task name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $task->name) }}" placeholder="">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Task description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="points">Points</label>
            <input type="number" class="form-control @error('points') is-invalid @enderror" id="points" name="points" value="{{ old('points', $task->points) }}" placeholder="">
            @error('points')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- You can add more fields as needed -->

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update Task</button>
        </div>

    </form>
</div>
@endsection
