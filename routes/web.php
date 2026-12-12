
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;

// Página inicial
Route::get('/', function () {
    return view('home');
})->name('home');

// Cadastro e login
Route::middleware('guest')->group(function () {

    Route::get('/cadastro', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/cadastro', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Vagas públicas
Route::get('/vagas', [JobController::class, 'index'])
    ->name('jobs.index');

Route::get('/vagas/{job}', [JobController::class, 'show'])
    ->name('jobs.show');

// Rotas protegidas
Route::middleware('auth')->group(function () {
    Route::put('/empresa/candidaturas/{application}', [CompanyController::class, 'updateApplication'])
    ->name('company.applications.update');

    Route::get('/empresa/vagas/{job}/candidatos', [CompanyController::class, 'applicants'])
    ->name('company.applicants');

    // Candidato
    Route::get('/perfil', [CandidateController::class, 'profile'])
        ->name('candidate.profile');

        Route::put('/perfil', [CandidateController::class, 'update'])
    ->name('candidate.update');

    // Candidaturas
    Route::get('/minhas-candidaturas', [ApplicationController::class, 'index'])
        ->name('applications.index');

    Route::post('/vagas/{job}/candidatar', [ApplicationController::class, 'store'])
        ->name('applications.store');

    // Empresa
    Route::get('/empresa', [CompanyController::class, 'dashboard'])
        ->name('company.dashboard');

    // Publicação de vagas
    Route::get('/empresa/vagas/criar', [JobController::class, 'create'])
        ->name('jobs.create');

    Route::post('/empresa/vagas', [JobController::class, 'store'])
        ->name('jobs.store');

});
