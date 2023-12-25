<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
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

// Route::get('/projects', function () {
//     return view('projects.list'); //projects/list.blade.php
// });
//

// Route::get('/subjects', [ProjectController::class, 'index']);

// // create
// Route::get('/subjects/create', [ProjectController::class, 'create']);
// Route::post('/subjects', [ProjectController::class, 'store']);

// // edit
// Route::get('/subjects/{id}/edit', [ProjectController::class, 'edit']); // {id} means that we read it from url
// Route::put('/subjects/{id}', [ProjectController::class, 'update']);

// Route::delete('/subjects/{id}', [ProjectController::class, 'delete']);

// Route::get('/subjects/{subject}', [ProjectController::class, 'show']);

Route::resource('subjects', ProjectController::class)->middleware('auth');//middleware will only allow authorized users to access // /subjects will be handled by projectController class.

Route::resource('subjects.tasks', TaskController::class)->shallow()->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('subjects.tasks.solutions', SolutionController::class)->middleware('auth');
Route::get('/subjects/{subject}/tasks/{task}/solutions/{solution}/evaluate', [SolutionController::class, 'evaluate'])->name('solutions.evaluate');
Route::post('/subjects/{subject}/tasks/{task}/solutions/{solution}/upload', [SolutionController::class, 'upload'])->name('solutions.upload');
// Route::put('/subjects/{subject}/tasks/{task}/solutions/{solution}', [SolutionController::class, 'update'])->name('solutions.update');
