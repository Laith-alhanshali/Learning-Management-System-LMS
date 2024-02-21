@extends('layouts.subject-layout')

@section('page')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Create a New Quiz</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('subjects.quizzes.store', ['subject' => $subject->id]) }}" method="post" id="createQuizForm">
                @csrf
                <div class="form-group">
                    <label for="name">Quiz Name:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" class="form-control" required></textarea>
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline:</label>
                    <input type="datetime-local" name="deadline" id="deadline" class="form-control" required>
                </div>

                <!-- Other fields as needed -->

                <button type="submit" class="btn btn-primary">Create Quiz</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    // Check for a success message in the session and show a pop-up if present
    @if(session('message'))
        Swal.fire({
            icon: 'success',
            title: '{{ session('message') }}',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            // Redirect to the subjects.show page after the pop-up is closed
            window.location.href = '{{ route("subjects.show", ["subject" => $subject->id]) }}';
        });
    @endif
</script>
@endsection
