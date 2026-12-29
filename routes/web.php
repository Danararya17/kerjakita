
<?php
use App\Http\Controllers\JobManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\AdminController;

// HALAMAN UTAMA
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// DETAIL LOWONGAN
Route::get('/lowongan/{job}', [HomeController::class, 'show'])
    ->name('jobs.show');

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// DASHBOARD KANDIDAT
Route::get('/dashboard', [CandidateController::class, 'index'])
    ->middleware(['auth', 'role:candidate'])
    ->name('candidate.dashboard');

// DASHBOARD ADMIN DAN HRD

// DASHBOARD ADMIN DAN CRUD LOWONGAN
Route::middleware(['auth', 'role:admin,hrd'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('lowongan', JobManagementController::class)
            ->except(['show']);

    });

