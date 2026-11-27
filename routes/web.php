<?php

use App\Http\Controllers\BatchController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/competitions', [CompetitionController::class, 'index'])
//     ->name('competitions.index');

Route::resource('competitions', CompetitionController::class);
Route::resource('faculties', FacultyController::class);
Route::resource('majors', MajorController::class);
Route::resource('batches', BatchController::class);
Route::resource('mentors', MentorController::class);
Route::resource('posts', PostController::class);

Route::get('/users/majors/{faculty_id}', [UserController::class, 'getMajors'])->name('users.majors');
Route::get('/users/next-code/{batch_id}', [UserController::class, 'getNextCode'])->name('users.next-code');
Route::resource('users', UserController::class);