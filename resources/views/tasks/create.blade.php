@extends('layouts.main')

@section('content')

<div class="container py-3">
    <h2>New Task</h2>
    <form action="{{ route('subjects.tasks.store', ['subject' => $subject->id] ) }}" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Task name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Task description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="points">Points</label>
            <input type="number" class="form-control @error('points') is-invalid @enderror" id="points" name="points" value="{{ old('points') }}" placeholder="">
            @error('points')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- You can add more fields as needed -->

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Add new Task</button>
        </div>

    </form>
</div>
@endsection
