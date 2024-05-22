@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4 mb-5 rounded-3d">
                <div class="card-body text-center">
                    <h2 class="card-title mb-4">Contact Information</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-user fa-2x"></i> <strong class="ml-2">Name:</strong> Al-Bara'a Al-Sharabi
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-envelope fa-2x"></i> <strong class="ml-2">Email:</strong> <a href="mailto:brebr2020@gmail.com">brebr2020@gmail.com</a>
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-linkedin fa-2x"></i> <strong class="ml-2">LinkedIn:</strong> <a href="https://www.linkedin.com/in/bara-a-al-sharabi-801226219/" target="_blank">LinkedIn</a>
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-github fa-2x"></i> <strong class="ml-2">GitHub:</strong> <a href="https://github.com/Baraa420/" target="_blank">GitHub</a>
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-facebook fa-2x"></i> <strong class="ml-2">Facebook:</strong> <a href="https://www.facebook.com/profile.php?id=100012428915890" target="_blank">Facebook</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s;
        background: linear-gradient(145deg, #f0f0f0, #ffffff);
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .rounded-3d {
        border-radius: 20px;
    }

    .list-group-item {
        background-color: transparent;
        border: none;
        display: flex;
        align-items: center;
        padding: 15px 20px;
        font-size: 1.1rem;
    }

    .list-group-item i {
        font-size: 2rem;
        margin-right: 15px;
        color: #007bff;
    }

    .list-group-item strong {
        margin-left: 10px;
    }

    .card-title {
        font-size: 2rem;
        color: #343a40;
        font-weight: bold;
    }

    a {
        color: #007bff;
        text-decoration: none;
        transition: color 0.2s;
    }

    a:hover {
        color: #0056b3;
        text-decoration: underline;
    }
</style>
@endsection
