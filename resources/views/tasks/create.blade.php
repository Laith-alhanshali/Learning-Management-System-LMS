@extends('layouts.main')

@section('content')

<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">New Task</h2>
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
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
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

            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Add new Task</button>
                <a href="/subjects/{{$subject['id']}}" class="btn btn-dark">Back to subject</a>
            </div>

        </form>
    </div>
</div>
@endsection
