@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-end mb-3"> <!-- Align the dropdown to the right -->
        <div class="form-group">
            <label for="sortSelect" class="font-weight-bold text-dark">Sort by:</label>
            <select id="sortSelect" class="form-control">
                <option value="credit_value">Credit Value</option>
                <option value="created_at">Created At</option>
                <option value="updated_at">Updated At</option>
                <option value="name">Name</option>
            </select>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-4 g-4" id="subjectCards">
        @foreach($subjects as $subject)
        <div class="col">
            <div class="card h-100 border-0 shadow-lg rounded-3d subject-card">
                <div class="position-relative">
                    @if ($subject['image_url'])
                    <img src="{{ $subject['image_url'] }}" class="card-img-top rounded-top-3d" alt="{{ $subject['name'] }}">
                    @else
                    <img src="https://wallpapers.com/images/featured/study-pictures-6ovzato85a4dtczb.jpg" class="card-img-top rounded-top-3d" alt="Default Image">
                    @endif
                    <div class="overlay"></div>
                </div>
                <div class="card-body position-relative text-dark">
                    <h5 class="card-title">{{ $subject['name'] }}</h5>
                    <p class="card-text"><small class="text-muted updated-at">Last updated {{ $subject->updated_at->diffForHumans() }}</small></p>
                    <p class="card-text"><small class="text-muted credit-value">Credit value {{ $subject->credit_value }}</small></p>
                    <a href="/subjects/{{ $subject['id'] }}" class="btn btn-primary stretched-link">Open</a>
                </div>
            </div>
        </div>
        @endforeach
        <div class="col">
            <div class="card h-100 border-0 shadow-lg rounded-3d subject-card">
                <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                    <h5 class="card-title">Create a new subject</h5>
                    <a href="/subjects/create" class="btn btn-primary btn-block mt-2">Create</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa; /* Light background color */
    }

    .container {
        background-color: rgba(255, 255, 255, 0.9);
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .card {
        transition: transform 0.3s;
        background-color: #fff;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .subject-card {
        background-color: #f0f0f0; /* Slightly darker background for subject cards */
    }

    .rounded-3d {
        border-radius: 15px;
    }

    .rounded-top-3d {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .overlay {
        background: rgba(0, 0, 0, 0); /* Adjust the alpha value as needed (0.1 for more transparency) */
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: bold;
    }

    .card-text {
        font-size: 0.9rem;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #545b62;
    }

    .form-group label {
        font-weight: bold;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sortSelect = document.getElementById('sortSelect');
        const subjectCards = document.getElementById('subjectCards');

        sortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            const sortedSubjects = [...subjectCards.children].sort((a, b) => {
                const aValue = getSortValue(a, sortBy);
                const bValue = getSortValue(b, sortBy);
                if (sortBy === 'name') {
                    return aValue.localeCompare(bValue);
                } else {
                    return aValue - bValue;
                }
            });
            subjectCards.innerHTML = '';
            sortedSubjects.forEach(subject => subjectCards.appendChild(subject));
        });

        function getSortValue(subjectCard, sortBy) {
            switch(sortBy) {
                case 'name':
                    return subjectCard.querySelector('.card-title').innerText.toLowerCase();
                case 'credit_value':
                    return parseInt(subjectCard.querySelector('.credit-value').innerText.split(' ')[2]);
                case 'created_at':
                    return new Date(subjectCard.querySelector('.created-at').innerText);
                case 'updated_at':
                    return new Date(subjectCard.querySelector('.updated-at').innerText.split(' ')[2]);
                default:
                    return '';
            }
        }
    });
</script>

@endsection
