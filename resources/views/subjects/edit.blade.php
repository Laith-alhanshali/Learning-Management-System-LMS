@extends('layouts.subject-layout')
@section('page')
<div class="container py-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4">Edit Subject</h2>
        <form action="/subjects/{{$subject['id']}}" method="post">
            @csrf
            @method('PUT')
            <div class="form-group mb-4">
                <label for="name" class="form-label">Subject Name</label>
                <input name="name" value="{{ old('name', $subject['name']) }}" type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Enter subject name">
                @error('name')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="editor_description" class="form-label">Description</label>
                <x-forms.tinymce-editor name="editor_description" :content="old('editor_description', $subject->description ?? '')" />
                @error('editor_description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="subject_code" class="form-label">Subject Code</label>
                <input name="subject_code" value="{{ old('subject_code', $subject['subject_code']) }}" type="text" class="form-control @error('subject_code') is-invalid @enderror" id="subject_code" placeholder="Enter subject code">
                @error('subject_code')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="credit_value" class="form-label">Credit Value</label>
                <input name="credit_value" value="{{ old('credit_value', $subject['credit_value']) }}" type="number" class="form-control @error('credit_value') is-invalid @enderror" id="credit_value" placeholder="Enter credit value">
                @error('credit_value')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="image_url" class="form-label">Background Image URL</label>
                <input name="image_url" value="{{ old('image_url', $subject['image_url']) }}" type="text" class="form-control @error('image_url') is-invalid @enderror" id="image_url" placeholder="Enter image URL">
                @error('image_url')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<style>
    .card {
        border-radius: 20px;
        background-color: #f8f9fa;
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s, border-color 0.3s;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        transition: background-color 0.3s, border-color 0.3s;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .invalid-feedback {
        font-size: 0.875em;
    }
</style>
@endsection
