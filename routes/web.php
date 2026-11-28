<?php

use App\Http\Controllers\BatchController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MentoringRequestController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\RoleRequirementController;
use App\Http\Controllers\TeamController;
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
Route::resource('posts', PostController::class); // tanpa create
Route::resource('role_requirements', RoleRequirementController::class); // tanpa create
Route::resource('responses', ResponseController::class); // tanpa create
Route::resource('teams', TeamController::class);

Route::resource('mentoring_requests', MentoringRequestController::class);
Route::get('mentoring_requests/{id}/assign-mentor',[MentoringRequestController::class, 'assignMentor'])->name('mentoring_requests.assign_mentor');
Route::post('mentoring_requests/{id}/assign-mentor',[MentoringRequestController::class, 'storeMentor'])->name('mentoring_requests.store_mentor');
Route::post('mentoring_requests/{id}/send-email',[MentoringRequestController::class, 'sendEmail'])->name('mentoring_requests.send_email');

Route::resource('users', UserController::class);

Route::resource('profiles', ProfileController::class);
Route::get('/profiles/get-majors/{faculty_id}', [ProfileController::class,'getMajors'])->name('profiles.getMajors');
Route::get('/profiles/get-next-code/{batch_id}', [ProfileController::class,'getNextCode'])->name('profiles.getNextCode');