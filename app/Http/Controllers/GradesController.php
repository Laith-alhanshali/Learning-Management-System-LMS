<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Task;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;

class GradesController extends Controller
{
    public function index(Subject $subject)
    {
        // Get the student's solutions
        $studentSolutions = Solution::where('submitter_name', auth()->user()->name)->get();

        // Get the student's answers
        $studentAnswers = Answer::where('submitter_name', auth()->user()->name)->get();

        // Group solutions by task
        $tasks = $studentSolutions->groupBy('task_id')->map(function ($solutions, $taskId) {
            $task = Task::find($taskId);
            $totalPoints = $task->points; // Get total points for the task
            $grade = $solutions->avg('evaluation_points');
            $percentageScore = $totalPoints > 0 ? ($grade / $totalPoints) * 100 : 0; // Calculate percentage score
            return ['name' => $task->name, 'grade' => $grade, 'total_points' => $totalPoints, 'percentage_score' => $percentageScore];
        })->values();

        // Group answers by quiz name
        $quizzes = $studentAnswers->groupBy('quiz_name')->map(function ($answers, $quizName) {
            $totalPoints = 0;

            foreach ($answers as $answer) {
                $quizzes = Quiz::where('title', $answer->quiz_name)->get();

                foreach ($quizzes as $quiz) {
                    foreach ($quiz->questions as $question) {
                        // Group options by question ID
                        $optionsByQuestion = $question->options->groupBy('question_id');

                        // Iterate through each group of options
                        foreach ($optionsByQuestion as $questionId => $options) {
                            // Get one of the options of the question (assuming each question has at least one option)
                            $option = $options->first();

                            // Add the points of the option to the total points
                            $totalPoints += $option->points;
                        }
                    }
                }
            }

            $grade = $answers->avg('grade');
            $percentageScore = $totalPoints > 0 ? ($grade / $totalPoints) * 100 : 0;
            return ['name' => $quizName, 'grade' => $grade, 'total_points' => $totalPoints, 'percentage_score' => $percentageScore];
        })->values();
        return view('grades.index', compact('subject', 'tasks', 'quizzes'));
    }

    public function showStudentGrades(Subject $subject, User $user)
    {
        // Get the student's solutions
        $studentSolutions = Solution::where('submitter_name', $user->name)->get();

        // Get the student's answers
        $studentAnswers = Answer::where('submitter_name', $user->name)->get();

        // Group solutions by task
        $tasks = $studentSolutions->groupBy('task_id')->map(function ($solutions, $taskId) {
            $task = Task::find($taskId);
            $totalPoints = $task->points; // Get total points for the task
            $grade = $solutions->avg('evaluation_points');
            $percentageScore = $totalPoints > 0 ? ($grade / $totalPoints) * 100 : 0; // Calculate percentage score
            return ['name' => $task->name, 'grade' => $grade, 'total_points' => $totalPoints, 'percentage_score' => $percentageScore];
        })->values();

        // Group answers by quiz name
        $quizzes = $studentAnswers->groupBy('quiz_name')->map(function ($answers, $quizName) {
            $totalPoints = 0;

            foreach ($answers as $answer) {
                $quizzes = Quiz::where('title', $answer->quiz_name)->get();

                foreach ($quizzes as $quiz) {
                    foreach ($quiz->questions as $question) {
                        // Group options by question ID
                        $optionsByQuestion = $question->options->groupBy('question_id');

                        // Iterate through each group of options
                        foreach ($optionsByQuestion as $questionId => $options) {
                            // Get one of the options of the question (assuming each question has at least one option)
                            $option = $options->first();

                            // Add the points of the option to the total points
                            $totalPoints += $option->points;
                        }
                    }
                }
            }

            $grade = $answers->avg('grade');
            $percentageScore = $totalPoints > 0 ? ($grade / $totalPoints) * 100 : 0;
            return ['name' => $quizName, 'grade' => $grade, 'total_points' => $totalPoints, 'percentage_score' => $percentageScore];
        })->values();

        return view('grades.show', compact('subject', 'user', 'tasks', 'quizzes'));
    }
}
