@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="card-title mb-4">Create Select Correct Quiz</h2>
        <form action="#" method="post">
            @csrf
            <div class="mb-3">
                <label for="question">Question:</label>
                <input type="text" class="form-control" id="question" name="question">
            </div>

            <!-- Add any additional form elements for creating a select correct quiz -->

            <button type="submit" class="btn btn-primary">Create Quiz</button>
        </form>
    </div>
</div>
@endsection
