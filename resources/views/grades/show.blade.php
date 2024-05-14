@extends('layouts.subject-layout')

@section('page')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        color: #333;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #007bff;
        font-size: 2.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    h2 {
        margin-top: 40px;
        margin-bottom: 20px;
        color: #343a40;
        font-size: 1.8rem;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    th {
        background-color: #007bff;
        color: #fff;
    }

    tbody tr:nth-of-type(odd) {
        background-color: #f8f9fa;
    }

    tbody tr:hover {
        background-color: #e9ecef;
    }

    .excellent { color: #28a745; }
    .good { color: #007bff; }
    .average { color: #ffc107; }
    .below-average { color: #dc3545; }
</style>

<div class="container">
    <h1>{{ $user->name }}'s Grades</h1>

    <h2>Tasks</h2>
    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Grade</th>
                <th>Total Points</th>
                <th>Percentage Score</th>
                <th>Performance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr>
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

    <h2>Quizzes</h2>
    <table>
        <thead>
            <tr>
                <th>Quiz</th>
                <th>Grade</th>
                <th>Total Points</th>
                <th>Percentage Score</th>
                <th>Performance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quizzes as $quiz)
            <tr>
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
@endsection
