@extends('layouts.main')

@section('content')
<body class="register-body">
<style>
    /* Add this style to your CSS file */
.register-body {
    overflow-y: auto !important;
    height: calc(100vh - 3.5rem) !important;
}

</style>
<div class="container mt-5">
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($availableSubjects as $subject)
        <div class="col">
            <div class="card h-100 border-0 shadow">
                <div class="position-relative">
                    @if ($subject->image_url)
                    <img src="{{ $subject->image_url }}" class="card-img-top" alt="{{ $subject->name }}">
                    @else
                    <img src="https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg" class="card-img-top" alt="Default Image">
                    @endif
                    <div class="overlay"></div>
                </div>
                <div class="card-body position-relative text-dark">
                    <h5 class="card-title">{{ $subject->name }}</h5>
                    <p class="card-text">{!! $subject->description !!}</p>
                    <p class="card-text"><small class="text-muted">Last updated {{ $subject->updated_at->diffForHumans() }}</small></p>
                    <p class="card-text"><small class="text-muted">Credit value {{ $subject->credit_value }}</small></p>
                    <div class="button-group">
                        <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-outline-primary">Details</a>
                        <form action="{{ route('subjects.register') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                            <button type="submit" class="btn btn-outline-success">Register</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    
    /* Existing Styles */
    .card {
        transition: transform 0.3s;
        background-color: #fff;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .overlay {
        background: rgba(0, 0, 0, 0);
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .card-title {
        font-size: 1.5rem;
    }

    .card-text {
        font-size: 0.9rem;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        /* Space between buttons */
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .button-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>
@endsection