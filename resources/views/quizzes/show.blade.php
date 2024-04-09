@extends('layouts.subject-layout')

@section('page')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">Quiz: {{ $quiz->title }}</div>

                <div class="card-body">
                    <form action="#" method="post">
                        @csrf
                        <ul class="list-group">
                            @foreach ($questions as $question)
                            <li class="list-group-item">
                                <p>{{ $question->question }}</p>
                                <div class="form-check">
                                    @foreach ($question->options as $option)
                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" id="option{{ $option->id }}" value="{{ $option->id }}">
                                    <label class="form-check-label" for="option{{ $option->id }}">
                                        {{ $option->text }}
                                    </label>
                                    <br>
                                    @endforeach
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        <button type="submit" class="btn btn-primary mt-3">Submit Quiz</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection