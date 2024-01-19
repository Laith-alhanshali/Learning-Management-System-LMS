@extends('layouts.main')

@section('content')

<div class="container text-center my-5">
  <div class="row">
    <div class="col-lg-8 mx-auto">
      <h1 class="display-3 font-weight-bold text-primary">Welcome to the <span class="text-dark">Learning Management System</span></h1>
      <p class="lead">Empowering your education journey with innovation and collaboration.</p>
      <hr class="my-4">
      <p class="h4 text-muted">Store, edit, and view your subjects seamlessly. Take control of your learning experience.</p>
      <a class="btn btn-outline-primary btn-lg mt-3" href="#" role="button">Get Started</a>
    </div>
  </div>
</div>

<style>
  body {
    background-color: #f8f9fa;
  }

  .container {
    border-radius: 15px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: #ffffff;
    padding: 40px;
  }

  .btn-outline-primary {
    color: #007bff;
    border-color: #007bff;
  }

  .btn-outline-primary:hover {
    background-color: #007bff;
    color: #ffffff;
  }
</style>

@endsection
