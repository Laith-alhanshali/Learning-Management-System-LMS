@extends('layouts.main')

@section('content')
<div class="container py-5">
    <style>
        body {
            overflow: auto !important;
            height: auto !important;
            background-color: #f0f2f5; /* Light background color */
        }

        .card-3d {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1), 0 6px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: #fff;
            padding: 20px;
        }

        .card-3d:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2), 0 12px 40px rgba(0, 0, 0, 0.2);
        }

        .form-control {
            border-radius: 10px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #ccc;
            transition: box-shadow 0.3s, border-color 0.3s;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s, transform 0.3s;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .invalid-feedback {
            font-size: 0.875em;
        }
    </style>

    <h2 class="text-center mb-4">Create a New Subject</h2>
    <div class="card card-3d">
        <form action="/subjects" method="post">
            @csrf
            <div class="form-group mb-4">
                <label for="name" class="form-label">Subject Name</label>
                <input name="name" value="{{ old('name', '') }}" type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter subject name">
                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="description" class="form-label">Description</label>
                <x-forms.tinymce-editor name="description" :content="old('description')" />
                @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="subject_code" class="form-label">Subject Code</label>
                <input name="subject_code" value="{{ old('subject_code', '') }}" type="text" class="form-control @error('subject_code') is-invalid @enderror" id="subject_code" placeholder="Enter subject code">
                @error('subject_code')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="credit_value" class="form-label">Credit Value</label>
                <input name="credit_value" value="{{ old('credit_value', '') }}" type="number" class="form-control @error('credit_value') is-invalid @enderror" id="credit_value" placeholder="Enter credit value">
                @error('credit_value')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="image_url" class="form-label">Background Image URL</label>
                <input name="image_url" value="{{ old('image_url', '') }}" type="text" class="form-control @error('image_url') is-invalid @enderror" id="image_url" placeholder="Enter background image URL">
                @error('image_url')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary">Add New Subject</button>
            </div>
        </form>
    </div>
</div>
@endsection
