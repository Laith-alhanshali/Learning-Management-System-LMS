@extends('layouts.subject-layout')

@section('page')
<style>
    .card-header {
        border-bottom: none;
    }

    .table thead th {
        background-color: #6c757d;
        color: #fff;
        border-color: #dee2e6;
        font-weight: bold;
    }

    .table tbody tr:nth-of-type(odd) {
        background-color: #f8f9fa;
    }

    .table-hover tbody tr:hover {
        background-color: #e9ecef;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    .bg-tasks {
        background-color: #6c757d !important;
        /* Gray color */
    }

    .bg-quizzes {
        background-color: #6c757d !important;
        /* Light gray */
    }

    .table-responsive {
        overflow-x: auto;
    }

    /* Light color for <td> items */
    .table td {
        background-color: #f8f9fa;
        /* Very light gray */
    }

    /* 3D effect for listed items */
    .listed-item {
        position: relative;
        transition: all 0.3s ease;
    }

    .listed-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        z-index: -1;
    }

    .listed-item:hover::after {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .teacher-view {
        display: none;
    }

    .student-view {
        display: block;
    }

    .view-grade-btn {
        color: #fff;
    }

    .view-grade-btn:hover {
        text-decoration: none;
    }

    .excellent { color: #28a745; }
    .good { color: #007bff; }
    .average { color: #ffc107; }
    .below-average { color: #dc3545; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg rounded p-4">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h2 class="mb-0">Grades</h2>
                </div>

                <div class="card-body">
                    <!-- Student View -->
                    <div class="student-view">
                        <div class="row mb-4">
                            <div class="col">
                                <h3 class="mb-0 bg-tasks text-white p-3 rounded">Tasks : <span>{{ count($tasks) }}</span></h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-info text-white">
                                        <th scope="col">Task</th>
                                        <th scope="col">Grade</th>
                                        <th scope="col">Total Points</th>
                                        <th scope="col">Percentage Score</th>
                                        <th scope="col">Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task)
                                    <tr class="listed-item">
                                        <td>{{ $task['name'] }}</td>
                                        <td>{{ $task['grade'] }}</td>
                                        <td>{{ $task['total_points'] }}</td>
                                        <td>{{ $task['percentage_score'] }}%</td>
                                        <td>
                                            @if($task['percentage_score'] >= 90)
                                                <span class="excellent">Excellent</span>
                                            @elseif($task['percentage_score'] >= 80)
                                                <span class="good">Good</span>
                                            @elseif($task['percentage_score'] >= 70)
                                                <span class="average">Average</span>
                                            @else
                                                <span class="below-average">Below Average</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-5 mb-4">
                            <div class="col">
                                <h3 class="mb-0 bg-quizzes text-white p-3 rounded">Quizzes : <span>{{ count($quizzes) }}</span></h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-info text-white">
                                        <th scope="col">Quiz</th>
                                        <th scope="col">Grade</th>
                                        <th scope="col">Total Points</th>
                                        <th scope="col">Percentage Score</th>
                                        <th scope="col">Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($quizzes as $quiz)
                                    <tr class="listed-item">
                                        <td>{{ $quiz['name'] }}</td>
                                        <td>{{ $quiz['grade'] }}</td>
                                        <td>{{ $quiz['total_points'] }}</td>
                                        <td>{{ $quiz['percentage_score'] }}%</td>
                                        <td>
                                            @if($quiz['percentage_score'] >= 90)
                                                <span class="excellent">Excellent</span>
                                            @elseif($quiz['percentage_score'] >= 80)
                                                <span class="good">Good</span>
                                            @elseif($quiz['percentage_score'] >= 70)
                                                <span class="average">Average</span>
                                            @else
                                                <span class="below-average">Below Average</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Teacher View -->
                    <div class="teacher-view">
                        <div class="row mb-4">
                            <div class="col">
                                <h3 class="mb-0 bg-tasks text-white p-3 rounded">Students</h3>
                            </div>
                        </div>
                        <div class="list-group">
                            @foreach($subject->students as $student)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $student->name }}</span>
                                <a href="{{ route('grades.show', ['subject' => $subject, 'user' => $student]) }}" class="btn btn-primary view-grade-btn">View Grade</a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript to toggle between teacher and student views
    document.addEventListener('DOMContentLoaded', function() {
        const userType = "{{ auth()->user()->is_teacher ? 'teacher' : 'student' }}";
        if (userType === 'teacher') {
            document.querySelectorAll('.teacher-view').forEach(element => element.style.display = 'block');
            document.querySelectorAll('.student-view').forEach(element => element.style.display = 'none');
        } else {
            document.querySelectorAll('.teacher-view').forEach(element => element.style.display = 'none');
            document.querySelectorAll('.student-view').forEach(element => element.style.display = 'block');
        }
    });
</script>
@endsection
