@extends('layouts.main')
@section('content')
<div class="container py-3">
    <style>
        body {
            overflow: auto !important;
            height: auto !important;
        }
    </style>
    <h2>New Subject</h2>
    <form action="/subjects" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Subject name</label>
            <input name="name" value=" {{old('name', '')}}" type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="">
            @error('name')
            <div class="invalid-feedback">
                {{$message}}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <x-forms.tinymce-editor name="description" :content="old('description')" />
            @error('description')
            <div class="invalid-feedback">
                {{$message}}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="subject_code">Subject Code</label>
            <input name="subject_code" value="{{ old('subject_code', '') }}" type="text" class="form-control @error('subject_code') is-invalid @enderror" id="subject_code" placeholder="">
            @error('subject_code')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="credit_value">Credit Value</label>
            <input name="credit_value" value="{{ old('credit_value', '') }}" type="number" class="form-control @error('credit_value') is-invalid @enderror" id="credit_value" placeholder="">
            @error('credit_value')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image_url">Background image URL</label>
            <input name="image_url" value="{{old('image_url', '')}}" type="text" class="form-control @error('image_url') is-invalid @enderror" id="image_url" placeholder="">
            <!-- this is a build in functionality of laravel, it can show the $message based on the validation you have in the controller method -->
            @error('image_url')
            <div class="invalid-feedback">
                {{$message}}
            </div>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Add new Subject</button>
        </div>

    </form>
</div>
@endsection