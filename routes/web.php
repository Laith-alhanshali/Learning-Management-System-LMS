<?php

use App\Http\Controllers\ContactController;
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
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/subjects/{subject}/tasks/{task}/solutions/{solution}/evaluate', [SolutionController::class, 'evaluate'])->name('solutions.evaluate');
Route::post('/subjects/{subject}/tasks/{task}/solutions/{solution}/upload', [SolutionController::class, 'upload'])->name('solutions.upload');
Route::post('/subjects/{subject}/drop', [ProjectController::class, 'drop'])->name('subjects.drop');

Route::resource('subjects', ProjectController::class)->middleware('auth');//middleware will only allow authorized users to access // /subjects will be handled by projectController class.
Route::resource('subjects.tasks', TaskController::class)->shallow()->middleware('auth');
Route::resource('subjects.tasks.solutions', SolutionController::class)->middleware('auth');
Route::resource('subjects.quizzes', QuizController::class)->shallow()->middleware('auth');
Route::resource('contact', ContactController::class)->only(['index'])->names('contact');

Auth::routes();