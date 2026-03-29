@extends('layouts.subject-layout')

@section('page')
<div class="container mt-4">
    <div class="card shadow-lg p-4 new-task-card">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">{{ $task->name }}</h2>
            <p class="card-text">{!! $task->description !!}</p>
            <p class="card-text"><strong>Points:</strong> {{ $task->points }}</p>
            <p class="card-text"><strong>Deadline:</strong> {{ $task->deadline ? $task->deadline : 'Not set' }}</p>

            @if (Auth::user()->is_teacher)
                @if (now() < $task->deadline)
                    <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning btn-lg mb-3">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                @else
                    <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-warning btn-lg mb-3">
                        <i class="fas fa-calendar-alt"></i> Extend Deadline
                    </a>
                @endif
            @endif

            @php
                $userSolution = $task->solutions->where('submitter_email', Auth::user()->email)->first();
            @endphp

            @if (!Auth::user()->is_teacher && now() < $task->deadline)
                @if ($userSolution)
                    <form action="{{ route('solutions.update', ['solution' => $userSolution->id]) }}" method="post" enctype="multipart/form-data">
                    @method('PUT')
                @else
                    <form class="d-inline" action="{{ route('subjects.tasks.solutions.store', ['subject' => $task->subject->id, 'task' => $task->id]) }}" method="post" enctype="multipart/form-data">
                @endif
                    @csrf
                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment:</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3">{{ $userSolution->comment ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Upload Solution:</label>
                        <input type="file" name="file" id="file" class="form-control" accept=".pdf, .doc, .docx, .zip, .rar, .cpp, .c">
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">{{ $userSolution ? 'Resubmit Solution' : 'Upload Solution' }}</button>
                    <input type="hidden" name="submission_date" value="{{ now() }}">
                </form>

                @if ($userSolution && $userSolution->file_path)
                    <p class="mt-3">
                        <strong>Uploaded File:</strong> {{ $userSolution->file_name }}
                    </p>
                @endif

                <div class="card shadow-lg p-4 new-task-card mt-4">
                    <div class="card-body">
                        <h4 class="mb-3">Try Your C/C++ Code</h4>
                        <form id="cpp-form" method="post" action="#">
                            @csrf
                            <div class="mb-3">
                                <label for="language-select" class="form-label">Select Language:</label>
                                <select id="language-select" class="form-select mb-3">
                                    <option value="cpp">C++</option>
                                    <option value="c">C</option>
                                </select>
                                <label for="cpp_code" class="form-label">Write Code:</label>
                                <textarea id="editor" name="cpp_code">
#include <stdio.h>
int main() {
    printf("Hello, World!\n");
    return 0;
}
                                </textarea>
                                <input type="hidden" name="task" value="{{ $task->id }}">
                            </div>
                            <button type="submit" class="btn btn-info btn-lg">Compile and Run</button>
                        </form>
                    </div>
                </div>

                <div id="output-container" class="mt-5" style="display: none;">
                    <h4>Compilation Result:</h4>
                    <div id="loading" class="alert alert-info" style="display: none;">
                        <strong>Loading...</strong>
                    </div>
                    <div id="output" class="alert alert-success" style="display: none;">
                        <strong>Output:</strong>
                        <pre id="output-content"></pre>
                    </div>
                    <div id="error" class="alert alert-danger" style="display: none;">
                        <strong>Errors:</strong>
                        <pre id="error-content"></pre>
                    </div>
                </div>
            @endif

            @if (Auth::user()->is_teacher)
                <div class="border p-3 mt-4">
                    <h4 class="mb-3">Submitted Solutions</h4>
                    @foreach ($task->solutions as $solution)
                        <div class="card mb-3 list-group-item-action rounded shadow-sm solution-item">
                            <div class="card-body">
                                <h5 class="card-title">{{ $solution->description }}</h5>
                                <p class="card-text"><strong>Submitter:</strong> {{ $solution->submitter_name }}</p>

                                @if ($solution->evaluation_points !== null)
                                    <p class="card-text"><strong>Evaluation Points:</strong> {{ $solution->evaluation_points }}</p>
                                @endif

                                <a href="{{ route('solutions.show', ['solution' => $solution->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> Solution Details
                                </a>

                                @if (Auth::user()->is_teacher && $solution->evaluation_points === null)
                                    <a href="{{ route('solutions.evaluate', ['subject' => $task->subject->id, 'task' => $task->id, 'solution' => $solution->id]) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-check-circle"></i> Evaluate
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <a style="margin-bottom: 20px;" href="{{ route('subjects.show', ['subject' => $task->subject->id]) }}" class="btn btn-dark btn-lg mt-4">
                <i class="fas fa-arrow-left"></i> Back to Subject
            </a>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.61.1/codemirror.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.61.1/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.61.1/mode/clike/clike.js"></script>

<style>
    .new-task-card {
        border-radius: 15px;
        background: #f8f9fa;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .new-task-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .form-label {
        font-weight: bold;
        color: #495057;
    }

    .form-control {
        border-radius: 10px;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }

    .form-control:focus {
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
    }

    .btn-primary, .btn-warning, .btn-success, .btn-dark, .btn-info {
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover, .btn-warning:hover, .btn-success:hover, .btn-dark:hover, .btn-info:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .list-group-item-action {
        transition: background-color 0.3s ease;
    }

    .list-group-item-action:hover {
        background-color: rgba(0, 0, 0, 0.1);
    }

    .solution-item {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .solution-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .alert {
        border-radius: 10px;
    }

    .CodeMirror {
        border: 1px solid #ced4da;
        border-radius: 5px;
        height: 300px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    // Initialize the CodeMirror editor
    var editor = CodeMirror.fromTextArea(document.getElementById("editor"), {
        lineNumbers: true,
        mode: "text/x-c++src",
        theme: "default"
    });

    // Handle the form submission
    document.getElementById('cpp-form').addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('editor').value = editor.getValue();
        var language = document.getElementById('language-select').value; // Get the selected language
        compileAndRun(editor.getValue(), language);
    });

    function compileAndRun(code, language) {
        console.log("Compiling and running the code...");
        document.getElementById('loading').style.display = 'block';
        fetch('https://emkc.org/api/v1/piston/execute', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                language: language,
                source: code
            })
        })
        .then(response => {
            document.getElementById('loading').style.display = 'none';
            console.log("Received response...");
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log("Processing data...", data);
            document.getElementById('output-container').style.display = 'block';
            if (data.stdout || data.stderr) {
                if (data.stdout) {
                    document.getElementById('output').style.display = 'block';
                    document.getElementById('output-content').textContent = data.stdout;
                    document.getElementById('error').style.display = 'none';
                } else {
                    document.getElementById('error').style.display = 'block';
                    document.getElementById('error-content').textContent = data.stderr;
                    document.getElementById('output').style.display = 'none';
                }
            } else {
                console.log("Unexpected response format:", data);
                document.getElementById('error').style.display = 'block';
                document.getElementById('error-content').textContent = "Unexpected response format.";
                document.getElementById('output').style.display = 'none';
            }
        })
        .catch(error => {
            document.getElementById('loading').style.display = 'none';
            console.error('Error:', error);
            document.getElementById('error').style.display = 'block';
            document.getElementById('error-content').textContent = error.toString();
            document.getElementById('output').style.display = 'none';
        });
    }

    // Handle the response from the upload form
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
    });
    @endif
</script>
@endsection
