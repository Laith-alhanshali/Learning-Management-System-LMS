<!-- resources/views/contact.blade.php -->

@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-3 mb-5 bg-white rounded">
                <div class="card-body text-center">
                    <h2 class="card-title">Contact Information</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-user"></i> <strong>Name:</strong> Al-Bara'a Al-Sharabi
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-envelope"></i> <strong>Email:</strong> brebr2020@gmail.com
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-linkedin"></i> <strong>LinkedIn:</strong> <a href="https://www.linkedin.com/in/bara-a-al-sharabi-801226219/" target="_blank">LinkedIn</a>
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-github"></i> <strong>GitHub:</strong> <a href="https://github.com/Baraa420/" target="_blank">GitHub</a>
                        </li>
                        <li class="list-group-item">
                            <i class="fab fa-facebook"></i> <strong>Facebook:</strong> <a href="https://www.facebook.com/profile.php?id=100012428915890" target="_blank">Facebook</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Add your custom styles here */
    /* For example: */
    .card {
        border: none;
        transition: transform 0.2s ease-in-out;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .list-group-item {
        background-color: #f8f9fa;
        border: none;
        display: flex;
        align-items: center;
    }

    .list-group-item i {
        font-size: 1.5rem;
        margin-right: 10px;
        color: #007bff;
    }

    a {
        color: #007bff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>
@endsection
