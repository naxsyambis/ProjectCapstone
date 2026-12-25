<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Notifikasi
    Route::get('/notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index']);
    Route::get('/notifikasi/pengaturan', [\App\Http\Controllers\NotifikasiController::class, 'pengaturan']);
    Route::put('/notifikasi/pengaturan', [\App\Http\Controllers\NotifikasiController::class, 'simpanPengaturan']);
    Route::post('/notifikasi/push-subscribe', [\App\Http\Controllers\NotifikasiController::class, 'subscribePush']);
    Route::post('/notifikasi/push-unsubscribe', [\App\Http\Controllers\NotifikasiController::class, 'unsubscribePush']);
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotifikasiController::class, 'bacaSemua']);
    Route::post('/notifikasi/{id}/baca', [\App\Http\Controllers\NotifikasiController::class, 'baca']);

    
    // Profil user
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update']);
    Route::put('/profil/onboarding', [\App\Http\Controllers\ProfileController::class, 'onboarding']);
    Route::post('/profil/foto', [\App\Http\Controllers\ProfileController::class, 'uploadFoto']);

    // Data anak milik user yang login
    Route::apiResource('anak', AnakController::class);

    // Assessment Pola Asuh (PSDQ-SF)
    Route::get('/assessment/pertanyaan', [\App\Http\Controllers\AssessmentController::class, 'pertanyaan']);
    Route::post('/assessment/submit', [\App\Http\Controllers\AssessmentController::class, 'submit']);
    Route::get('/assessment/history', [\App\Http\Controllers\AssessmentController::class, 'history']);
    Route::get('/assessment/{id}', [\App\Http\Controllers\AssessmentController::class, 'show']);

    // Screening Tumbuh Kembang Sosial-Emosional Anak (BPSC / PPSC)
    Route::get('/anak/{id_anak}/screening/pertanyaan', [\App\Http\Controllers\ScreeningController::class, 'pertanyaan']);
    Route::post('/anak/{id_anak}/screening/submit', [\App\Http\Controllers\ScreeningController::class, 'submit']);
    Route::get('/anak/{id_anak}/screening/history', [\App\Http\Controllers\ScreeningController::class, 'history']);
    Route::get('/anak/{id_anak}/screening/{id_screening}', [\App\Http\Controllers\ScreeningController::class, 'show']);

    // Materi Pembelajaran (Learning Path)
    Route::get('/materi', [\App\Http\Controllers\MateriController::class, 'index']);
    Route::get('/materi/{id}', [\App\Http\Controllers\MateriController::class, 'show']);
    Route::post('/materi/{id}/progress', [\App\Http\Controllers\MateriController::class, 'updateProgress']);

    // Kuis Pemahaman
    Route::get('/materi/{id_materi}/quiz', [\App\Http\Controllers\QuizController::class, 'showByMateri']);
    Route::post('/quiz/{id_quiz}/submit', [\App\Http\Controllers\QuizController::class, 'submit']);
    Route::get('/quiz/history', [\App\Http\Controllers\QuizController::class, 'history']);

    // Parenting Mission (Misi Harian ASQ:SE-2 per Anak)
    Route::get('/anak/{id_anak}/missions', [\App\Http\Controllers\MissionController::class, 'indexByAnak']);
    Route::post('/anak/{id_anak}/missions/{id_misi}/start', [\App\Http\Controllers\MissionController::class, 'start']);
    Route::post('/anak/{id_anak}/missions/{id_misi}/complete', [\App\Http\Controllers\MissionController::class, 'complete']);

    // Route Khusus Admin (CRUD User, Soal, Materi, Kuis, & Misi)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/ping', fn () => ['message' => 'halo admin']);

        // Statistik & hasil (read-only)
        Route::get('/stats', [AdminController::class, 'getStats']);
        Route::get('/hasil-assessment', [AdminController::class, 'getHasilAssessment']);
        Route::get('/hasil-screening', [AdminController::class, 'getHasilScreening']);

        // Admin CRUD User
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::post('/users', [AdminController::class, 'storeUser']);
        Route::put('/users/{id}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);

        // Admin CRUD Soal Asesmen Pola Asuh (PSDQ-SF)
        Route::get('/pertanyaan-assessment', [AdminController::class, 'getPertanyaanAssessment']);
        Route::post('/pertanyaan-assessment', [AdminController::class, 'storePertanyaanAssessment']);
        Route::put('/pertanyaan-assessment/{id}', [AdminController::class, 'updatePertanyaanAssessment']);
        Route::delete('/pertanyaan-assessment/{id}', [AdminController::class, 'deletePertanyaanAssessment']);

        // Admin CRUD Soal Skrining Anak (BPSC & PPSC)
        Route::get('/pertanyaan-screening', [AdminController::class, 'getPertanyaanScreening']);
        Route::post('/pertanyaan-screening', [AdminController::class, 'storePertanyaanScreening']);
        Route::put('/pertanyaan-screening/{id}', [AdminController::class, 'updatePertanyaanScreening']);
        Route::delete('/pertanyaan-screening/{id}', [AdminController::class, 'deletePertanyaanScreening']);

        // Admin CRUD Materi (store & update lewat AdminController, hapus tetap di MateriController)
        Route::post('/materi', [AdminController::class, 'storeMateri']);
        Route::put('/materi/{id}', [AdminController::class, 'updateMateri']);
        Route::delete('/materi/{id}', [\App\Http\Controllers\MateriController::class, 'destroy']);

        // Admin CRUD Quiz
        Route::get('/quiz', [AdminController::class, 'getQuizList']);
        Route::post('/quiz', [AdminController::class, 'storeQuiz']);
        Route::put('/quiz/{id}', [AdminController::class, 'updateQuiz']);
        Route::delete('/quiz/{id}', [\App\Http\Controllers\QuizController::class, 'destroy']);

        // Admin CRUD Mission
        Route::get('/missions', [AdminController::class, 'getMissionsList']);
        Route::post('/missions', [AdminController::class, 'storeMission']);
        Route::put('/missions/{id}', [AdminController::class, 'updateMission']);
        Route::delete('/missions/{id}', [\App\Http\Controllers\MissionController::class, 'destroy']);
    });
});