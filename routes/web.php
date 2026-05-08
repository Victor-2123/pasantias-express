<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\VocationalTestController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\RetoController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Autenticación
Route::get('/auth', [AuthController::class, 'showAuth'])->name('auth');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Password recovery
Route::get('/forgot-password', fn() => view('forgot-password'))->name('forgot.password');
Route::post('/password/send-code',  [PasswordResetController::class, 'sendCode']);
Route::post('/password/verify-code',[PasswordResetController::class, 'verifyCode']);
Route::post('/password/reset',      [PasswordResetController::class, 'resetPassword']);

// Dashboards (protegidos por lógica del controlador)
Route::get('/dashboard/alumno', [DashboardController::class, 'alumno'])->name('dashboard.alumno');
Route::get('/dashboard/mentor', [DashboardController::class, 'mentor'])->name('dashboard.mentor');
Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
Route::get('/dashboard/counts', [DashboardController::class, 'getCounts'])->name('dashboard.counts');
Route::post('/dashboard/start-reto', [DashboardController::class, 'startReto'])->name('dashboard.startReto');
Route::post('/dashboard/cancel-reto', [DashboardController::class, 'cancelReto'])->name('dashboard.cancelReto');
Route::post('/dashboard/dismiss-notificacion', [DashboardController::class, 'dismissNotificacion'])->name('dashboard.dismissNotificacion');


// Test Vocacional
Route::get('/test-vocacional',        [VocationalTestController::class, 'show'])->name('test.show');
Route::post('/test-vocacional/submit', [VocationalTestController::class, 'submit'])->name('test.submit');
Route::get('/test-vocacional/history', [VocationalTestController::class, 'history'])->name('test.history');
Route::get('/test-vocacional/report', [VocationalTestController::class, 'downloadReport'])->name('test.report');

// Actividad reciente / Historial de vistas
Route::post('/career/view',          [DashboardController::class, 'recordCareerView'])->name('career.view');
Route::get('/career/recent',         [DashboardController::class, 'getRecentActivities'])->name('career.recent');

// Submissions (Retos)
Route::post('/submission/store',     [SubmissionController::class, 'store'])->name('submission.store');
Route::post('/submission/status',    [SubmissionController::class, 'status'])->name('submission.status');
Route::post('/submission/retry',     [SubmissionController::class, 'retry'])->name('submission.retry');
Route::get('/submission/{id}/file',  [SubmissionController::class, 'serveFile'])->name('submission.file');
Route::get('/submission/mine',       [SubmissionController::class, 'mySubmissions'])->name('submission.mine');
Route::post('/submission/message',   [SubmissionController::class, 'sendMessage'])->name('submission.message');
Route::post('/submission/grade',     [SubmissionController::class, 'grade'])->name('submission.grade');
Route::post('/submission/threads',   [SubmissionController::class, 'getThreads'])->name('submission.threads');

// Creador de Retos (Mentor)
Route::post('/reto/store',           [RetoController::class, 'store'])->name('reto.store');
