@extends('layouts.main')

@section('content')

<div class="container text-center my-5 py-5">
  <div class="row">
    <div class="col-lg-8 mx-auto">
      <!-- University Icon -->
      <img src="{{ asset('images/ELTE_logo.png') }}" alt="University Icon" class="img-fluid mb-4" style="max-width: 150px;">

      <h1 class="display-3 font-weight-bold text-primary mb-4">Welcome to the <span class="text-dark">Learning Management System</span></h1>
      <p class="lead mb-4">Empowering your education journey with innovation and collaboration.</p>
      <hr class="my-4">
      <p class="h4 text-muted mb-4">Store, edit, and view your subjects seamlessly. Take control of your learning experience.</p>
      <a class="btn btn-primary btn-lg mt-3" href="#" role="button">
        <i class="fas fa-arrow-right mr-2" ></i>Get Started
      </a>
    </div>
  </div>
</div>

<style>
  body {
    background-color: #f8f9fa;
  }

  .container {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    background-color: #ffffff;
    padding: 60px;
  }

  .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    padding: 10px 20px;
    font-size: 1.2em;
  }

  .btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
  }

  .text-primary {
    color: #007bff !important;
  }

  .text-dark {
    color: #343a40 !important;
  }

  .lead {
    font-size: 1.25rem;
    font-weight: 300;
  }

  .h4 {
    font-size: 1.5rem;
  }
</style>

@endsection
