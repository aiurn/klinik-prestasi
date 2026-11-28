<?php

use App\Http\Controllers\Auth\LoginController;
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
use App\Http\Controllers\Mahasiswa\CompetitionPostController;
use App\Http\Controllers\Mahasiswa\ApplicationHistoryController;
use App\Http\Controllers\Mahasiswa\TeamMahasiswaController;
use App\Http\Controllers\Mahasiswa\MentoringRequestMahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mahasiswa\DashboardController;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/', [LoginController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    // Khusus admin
    Route::prefix('admin')
        // ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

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
            Route::get('mentoring_requests/{id}/assign-mentor', [MentoringRequestController::class, 'assignMentor'])->name('mentoring_requests.assign_mentor');
            Route::post('mentoring_requests/{id}/assign-mentor', [MentoringRequestController::class, 'storeMentor'])->name('mentoring_requests.store_mentor');
            Route::post('mentoring_requests/{id}/send-email', [MentoringRequestController::class, 'sendEmail'])->name('mentoring_requests.send_email');

            Route::resource('users', UserController::class);

            Route::resource('profiles', ProfileController::class);
            Route::get('/profiles/get-majors/{faculty_id}', [ProfileController::class, 'getMajors'])->name('profiles.getMajors');
            Route::get('/profiles/get-next-code/{batch_id}', [ProfileController::class, 'getNextCode'])->name('profiles.getNextCode');
        });

    // Khusus mahasiswa
    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->middleware('role:mahasiswa')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::get('/competitions', [CompetitionPostController::class, 'index'])
                ->name('competitions.index');
            Route::get('/competitions/{postId}', [CompetitionPostController::class, 'show'])
                ->name('competitions.show');
            Route::post('/competitions/{postId}/apply', [CompetitionPostController::class, 'store'])
                ->name('competitions.apply');

            Route::get('/applications', [ApplicationHistoryController::class, 'index'])
                ->name('applications.index');

            Route::get('/teams', [TeamMahasiswaController::class, 'index'])
                ->name('teams.index');

            Route::get('/mentoring', [MentoringRequestMahasiswaController::class, 'index'])
                ->name('mentoring.index');

            Route::post('/mentoring', [MentoringRequestMahasiswaController::class, 'store'])
                ->name('mentoring.store');
        });
});
