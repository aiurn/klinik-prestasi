<?php

use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/competitions', [CompetitionController::class, 'index'])
//     ->name('competitions.index');

Route::resource('competitions', CompetitionController::class);
Route::resource('faculties', FacultyController::class);