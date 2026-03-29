<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\CustomForgotPasswordController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GradesController;
use App\Http\Controllers\PeopleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $YO = 20;
    return view('main', [
        'YearsOld' => $YO,
    ]);
});

Route::get('/subjects/register', [ProjectController::class, 'showRegisterForm'])->name('subjects.register')->middleware('auth');
Route::post('/subjects/register', [ProjectController::class, 'registerSubject'])->middleware('auth');
Route::get('/subjects/{subject}/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/subjects/{subject}/people', [PeopleController::class, 'index'])->name('people.index');
Route::get('/subjects/{subject}/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/subjects/{subject}/files', [FileController::class, 'index'])->name('files.index');
Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
Route::delete('/subjects/{subject}/files/{file}', [FileController::class, 'destroy'])->name('subjects.files.destroy');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/subjects/{subject}/tasks/{task}/solutions/{solution}/evaluate', [SolutionController::class, 'evaluate'])->name('solutions.evaluate');
Route::post('/subjects/{subject}/tasks/{task}/solutions/{solution}/upload', [SolutionController::class, 'upload'])->name('solutions.upload');
Route::post('/subjects/{subject}/drop', [ProjectController::class, 'drop'])->name('subjects.drop');

// Route for handling quiz creation form submission and redirection
// Route::get('/subjects/{subject}/quizzes/list', [QuizController::class, 'list'])->name('quizzes.list');
Route::post('/subjects/{subject}/quizzes/process-type-selection', [QuizController::class, 'processTypeSelection'])->name('quizzes.processTypeSelection');
Route::get('/subjects/{subject}/quizzes/multiple-choice', [QuizController::class, 'createMultipleChoice'])->name('quizzes.createMultipleChoice');
Route::post('/subjects/{subject}/quizzes/multiple-choice', [QuizController::class, 'storeMultipleChoice'])->name('quizzes.storeMultipleChoice');
Route::get('/subjects/{subject}/quizzes/essay', [QuizController::class, 'createEssay'])->name('quizzes.createEssay');
Route::post('/subjects/{subject}/quizzes/essay', [QuizController::class, 'storeEssay'])->name('quizzes.storeEssay');
Route::get('/subjects/{subject}/quizzes/select-correct', [QuizController::class, 'createSelectCorrect'])->name('quizzes.createSelectCorrect');
Route::post('/subjects/{subject}/quizzes/select-correct', [QuizController::class, 'storeSelectCorrect'])->name('quizzes.storeSelectCorrect');
Route::post('/subjects/{subject}/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
Route::get('/subjects/{subject}/quizzes/{quiz}/results/{grade}', [QuizController::class, 'showResults'])->name('quizzes.showResults');
Route::get('/subjects/{subject}/quizzes/{quiz}/submissions', [QuizController::class, 'viewSubmissions'])->name('quizzes.viewSubmissions');
Route::get('quizzes/{subject}/quiz/{quiz}/submission/{userId}', [QuizController::class, 'viewSubmissionDetails'])->name('quizzes.viewSubmissionDetails');
Route::put('/subjects/{subject}/quizzes/{quiz}/users/{userId}/update-grade', [QuizController::class, 'updateGrade'])->name('quizzes.updateGrade');

Route::get('/subjects/{subject}/grades', [GradesController::class, 'index'])->name('grades.index');
Route::get('/subjects/{subject}/grades/{user}', [GradesController::class, 'showStudentGrades'])->name('grades.show');

// compile c++ code
Route::post('/solutions/compile', [SolutionController::class, 'compile'])->name('solutions.compile');

// Password Reset Routes
Route::get('password/reset', [CustomForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [CustomForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Search For Students
Route::get('/subjects/{subject}/students/search', [ProjectController::class, 'searchStudents'])->name('subjects.students.search');

Route::resource('subjects', ProjectController::class)->middleware('auth');//middleware will only allow authorized users to access // /subjects will be handled by projectController class.
Route::resource('subjects.tasks', TaskController::class)->shallow()->middleware('auth');
Route::resource('subjects.announcements', AnnouncementController::class)->shallow()->middleware('auth');
Route::resource('subjects.tasks.solutions', SolutionController::class)->shallow()->middleware('auth');
Route::resource('contact', ContactController::class)->only(['index'])->names('contact');
Route::resource('subjects.files', FileController::class)->shallow()->middleware('auth');
Route::get('/subjects/{subject}/quizzes', [QuizController::class, 'index'])->name('quizzes.list');
Route::resource('subjects.quizzes', QuizController::class)->shallow()->middleware('auth');

Auth::routes();
Auth::routes();