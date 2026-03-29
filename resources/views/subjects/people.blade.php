@extends('layouts.subject-layout')

@section('page')
<div class="d-flex">
    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container-fluid py-5">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="mt-4">
                @if (Auth::user()->is_teacher)
                <!-- Add Student Button -->
                <div class="mb-3">
                    <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <i class="fas fa-user-plus"></i> Add Student
                    </button>
                </div>
                @endif
                @if (Auth::user()->is_teacher || Auth::user()->subjects->contains($subject))

                <!-- Container for Students List -->
                <div class="card shadow-sm p-4 bg-light rounded-3d">
                    <div class="list-group">
                        <!-- Authenticated User -->
                        <div class="list-group-item list-group-item-action rounded shadow-sm mb-3 hover-shadow" data-bs-toggle="modal" data-bs-target="#userModal" data-user-id="{{ Auth::id() }}" data-user-name="{{ Auth::user()->name }}" data-user-role="{{ Auth::user()->is_teacher ? 'Teacher' : 'Student' }}" data-user-created="{{ Auth::user()->created_at }}" data-user-updated="{{ Auth::user()->updated_at }}">
                            <div class="d-flex justify-content-start align-items-center">
                                <!-- User Icon -->
                                <i class="fas fa-user-circle fa-2x me-3 text-primary"></i>
                                <div>
                                    <span class="fw-bold">{{ Auth::user()->name }}</span>
                                    @if (Auth::user()->is_teacher)
                                    <span class="badge bg-primary">Teacher</span>
                                    @else
                                    <span class="badge bg-secondary">Student</span>
                                    @endif
                                </div>
                            </div>
                            <!-- Add any additional user details here -->
                        </div>

                        <!-- Other Students -->
                        @foreach($subject->students as $student)
                        <div class="list-group-item list-group-item-action rounded shadow-sm mb-3 hover-shadow" data-bs-toggle="modal" data-bs-target="#userModal" data-user-id="{{ $student->id }}" data-user-name="{{ $student->name }}" data-user-role="{{ $student->is_teacher ? 'Teacher' : 'Student' }}" data-user-created="{{ $student->created_at }}" data-user-updated="{{ $student->updated_at }}">
                            <div class="d-flex justify-content-start align-items-center">
                                <!-- User Icon -->
                                <i class="fas fa-user-circle fa-2x me-3 text-secondary"></i>
                                <div>
                                    <span class="fw-bold">{{ $student->name }}</span>
                                    @if ($student->is_teacher)
                                    <span class="badge bg-primary">Teacher</span>
                                    @else
                                    <span class="badge bg-secondary">Student</span>
                                    @endif
                                </div>
                            </div>
                            <!-- Add any additional student details here -->
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3d">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">Add Student to Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Search Input -->
                <div class="input-group mb-3">
                    <input type="text" id="studentSearch" class="form-control" placeholder="Search for students...">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton">Search</button>
                </div>
                <!-- List of Unregistered Students -->
                <ul class="list-group" id="studentList">
                    @foreach($allStudents as $student)
                    @unless($subject->students->contains($student))
                    <li class="list-group-item d-flex justify-content-between align-items-center student-item">
                        {{ $student->name }} ({{ $student->email }})
                        <form action="{{ route('subjects.register') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <button type="submit" class="btn btn-success">Register</button>
                        </form>
                    </li>
                    @endunless
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3d">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-start align-items-center mb-3">
                    <!-- User Icon -->
                    <i class="fas fa-user-circle fa-3x me-3 text-secondary"></i>
                    <div>
                        <p><strong>Name:</strong> <span id="user-name"></span></p>
                        <p><strong>Role:</strong> <span id="user-role"></span></p>
                        <p><strong>Created At:</strong> <span id="user-created"></span></p>
                        <p><strong>Updated At:</strong> <span id="user-updated"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var userModal = document.getElementById('userModal');
    userModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var userName = button.getAttribute('data-user-name');
        var userRole = button.getAttribute('data-user-role');
        var userCreated = new Date(button.getAttribute('data-user-created')).toLocaleString();
        var userUpdated = new Date(button.getAttribute('data-user-updated')).toLocaleString();

        var modalName = userModal.querySelector('#user-name');
        var modalRole = userModal.querySelector('#user-role');
        var modalCreated = userModal.querySelector('#user-created');
        var modalUpdated = userModal.querySelector('#user-updated');

        modalName.textContent = userName;
        modalRole.textContent = userRole;
        modalCreated.textContent = userCreated;
        modalUpdated.textContent = userUpdated;
    });

    // Search functionality with AJAX
    document.getElementById('searchButton').addEventListener('click', function() {
        var searchTerm = document.getElementById('studentSearch').value;
        searchStudents(searchTerm);
    });

    function searchStudents(searchTerm) {
        var subjectId = "{{ $subject->id }}";
        fetch(`/subjects/${subjectId}/students/search?search=${searchTerm}`)
            .then(response => response.json())
            .then(data => {
                var studentList = document.getElementById('studentList');
                studentList.innerHTML = '';

                data.forEach(student => {
                    var studentItem = document.createElement('li');
                    studentItem.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center', 'student-item');
                    studentItem.innerHTML = `
                        ${student.name} (${student.email})
                        <form action="{{ route('subjects.register') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="subject_id" value="${subjectId}">
                            <input type="hidden" name="student_id" value="${student.id}">
                            <button type="submit" class="btn btn-success">Register</button>
                        </form>
                    `;
                    studentList.appendChild(studentItem);
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
</script>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .btn-outline-primary, .btn-outline-success {
        transition: background-color 0.3s, color 0.3s;
    }

    .btn-outline-primary:hover {
        background-color: #007bff;
        color: #ffffff;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        color: #ffffff;
    }

    .list-group-item {
        border-radius: 15px;
    }

    .modal-content {
        border-radius: 15px;
    }

    .btn-close {
        outline: none;
    }

    .rounded-3d {
        border-radius: 20px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
    }

    .card {
        background-color: #f8f9fa;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .modal-body {
        background-color: #f8f9fa;
    }
</style>
@endsection
