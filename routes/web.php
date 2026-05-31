<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;

require __DIR__ . '/auth.php';

// Redirect root ke dashboard
Route::get('/', fn() => redirect()->route('user.dashboard'))->middleware('auth');

Route::middleware('auth')->group(function () {

    // ── USER ROUTES ──────────────────────────────────────────────────────────
    Route::prefix('dashboard')->name('user.')->group(function () {

        Route::get('/', fn() => view('user.dashboard'))->name('dashboard');

        // Materi belajar
        Route::get('/materi', [User\MaterialController::class, 'index'])
             ->name('materials.index');
        Route::get('/materi/{material:slug}', [User\MaterialController::class, 'show'])
             ->name('materials.show');

        // Tryout Resmi
        Route::get('/tryout', [User\ExamController::class, 'tryoutIndex'])
             ->name('exam.tryout.index');
        Route::post('/tryout/{exam}/mulai', [User\ExamController::class, 'startTryout'])
             ->name('exam.tryout.start');

        // Latihan Mandiri
        Route::get('/latihan', [User\ExamController::class, 'mandiriForm'])
             ->name('exam.mandiri.form');
        Route::post('/latihan/mulai', [User\ExamController::class, 'startMandiri'])
             ->name('exam.mandiri.start');

        // Sesi Ujian
        Route::get('/sesi/{session}', [User\ExamController::class, 'session'])
             ->name('exam.session');
        Route::post('/sesi/{session}/jawab', [User\ExamController::class, 'saveAnswer'])
             ->name('exam.answer');
        Route::post('/sesi/{session}/submit', [User\ExamController::class, 'submit'])
             ->name('exam.submit');
        Route::get('/sesi/{session}/hasil', [User\ExamController::class, 'result'])
             ->name('exam.result');

        // Riwayat
        Route::get('/riwayat', [User\ExamController::class, 'history'])
             ->name('exam.history');
    });

    // ── ADMIN ROUTES ─────────────────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

        Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');

        // Bank Soal
        Route::resource('questions', Admin\QuestionController::class);

        // Paket Tryout
        Route::resource('exams', Admin\ExamController::class);
        Route::get('exams/{exam}/soal', [Admin\ExamController::class, 'editQuestions'])
             ->name('exams.questions.edit');
        Route::put('exams/{exam}/soal', [Admin\ExamController::class, 'syncQuestions'])
             ->name('exams.questions.sync');

        // Materi
        Route::resource('materials', Admin\MaterialController::class);
    });
});