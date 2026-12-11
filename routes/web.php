<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\Chapter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Guru\ChapterController;
use App\Http\Controllers\Guru\GameItemController;
use App\Http\Controllers\Guru\MaterialController as GuruMaterialController;
use App\Http\Controllers\Guru\QuestionController;
use App\Http\Controllers\Guru\QuizController as GuruQuizController;
use App\Http\Controllers\Guru\ResultController;
use App\Http\Controllers\Guru\SchoolClassController;
use App\Http\Controllers\Guru\StudentController;
use App\Http\Controllers\Siswa\AttemptController;
use App\Http\Controllers\Siswa\GameController;
use App\Http\Controllers\Siswa\MaterialController as SiswaMaterialController;
use App\Http\Controllers\Siswa\QuizController as SiswaQuizController;

Route::get('/', function () {
    $chapters = Schema::hasTable('chapters')
        ? Chapter::orderBy('order')->get()
        : collect();

    return view('welcome', compact('chapters'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');
        Route::resource('students', StudentController::class);
        Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'school_class']);
        Route::resource('chapters', ChapterController::class);
        Route::get('/materials/{material}/qr-download', [GuruMaterialController::class, 'downloadQr'])->name('materials.qr-download');
        Route::resource('materials', GuruMaterialController::class);
        Route::get('/quizzes/{quiz}/qr-download', [GuruQuizController::class, 'downloadQr'])->name('quizzes.qr-download');
        Route::resource('quizzes', GuruQuizController::class);
        Route::resource('quizzes.questions', QuestionController::class)->except(['index']);
        Route::resource('game-items', GameItemController::class);

        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/export/excel', [ResultController::class, 'exportExcel'])->name('results.export.excel');
        Route::get('/results/{attempt}', [ResultController::class, 'show'])->name('results.show');
    });

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');
        Route::get('/materials', [SiswaMaterialController::class, 'index'])->name('materials.index');
        Route::get('/materials/{material}', [SiswaMaterialController::class, 'show'])->name('materials.show');
        Route::get('/quizzes', [SiswaQuizController::class, 'index'])->name('quizzes.index');
        Route::get('/quizzes/{quiz}', [SiswaQuizController::class, 'show'])->name('quizzes.show');
        Route::get('/quizzes/{quiz}/start', [SiswaQuizController::class, 'start'])->name('quizzes.start');
        Route::post('/quizzes/{quiz}/submit', [SiswaQuizController::class, 'submit'])->name('quizzes.submit');
        Route::get('/attempts', [AttemptController::class, 'index'])->name('attempts.index');
        Route::get('/attempts/{attempt}', [AttemptController::class, 'show'])->name('attempts.show');
        Route::get('/games', [GameController::class, 'index'])->name('games.index');
        Route::get('/games/tebak/{chapter}', [GameController::class, 'playTebak'])->name('games.tebak.play');
        Route::post('/games/tebak/{chapter}', [GameController::class, 'submitTebak'])->name('games.tebak.submit');
        Route::get('/games/memori/{chapter}', [GameController::class, 'playMemori'])->name('games.memori.play');
        Route::post('/games/memori/{chapter}', [GameController::class, 'submitMemori'])->name('games.memori.submit');
        Route::get('/games/kronologi/{chapter}', [GameController::class, 'playKronologi'])->name('games.kronologi.play');
        Route::post('/games/kronologi/{chapter}', [GameController::class, 'submitKronologi'])->name('games.kronologi.submit');
        Route::get('/games/benar-salah/{chapter}', [GameController::class, 'playBenarSalah'])->name('games.benar_salah.play');
        Route::post('/games/benar-salah/{chapter}', [GameController::class, 'submitBenarSalah'])->name('games.benar_salah.submit');
        Route::get('/games/petunjuk-bertahap/{chapter}', [GameController::class, 'playPetunjukBertahap'])->name('games.petunjuk_bertahap.play');
        Route::post('/games/petunjuk-bertahap/{chapter}', [GameController::class, 'submitPetunjukBertahap'])->name('games.petunjuk_bertahap.submit');
        Route::get('/games/susun-kata/{chapter}', [GameController::class, 'playSusunKata'])->name('games.susun_kata.play');
        Route::post('/games/susun-kata/{chapter}', [GameController::class, 'submitSusunKata'])->name('games.susun_kata.submit');
        Route::get('/leaderboard', [GameController::class, 'leaderboard'])->name('leaderboard');
    });
