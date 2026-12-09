<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LearningSessionController;

Route::get('/', function () {
    return view('welcome');
});

// Route demo game Kenali Benda
Route::get('/games/kenali-benda', function () {
    return view('games.kenali-benda');
})->name('games.kenali-benda');

// Route game Mengenal Warna
Route::get('/games/mengenal-warna', function () {
    return view('games.mengenal-warna');
})->name('games.mengenal-warna');

// Route game Rutinitas Sehari-hari
Route::get('/games/rutinitas-sehari-hari', function () {
    return view('games.rutinitas-sehari-hari');
})->name('games.rutinitas-sehari-hari');

// Route game Cocokkan Gambar
Route::get('/games/cocokkan-gambar', function () {
    return view('games.cocokkan-gambar');
})->name('games.cocokkan-gambar');

// Route game Ayo Duduk
Route::get('/games/ayo-duduk', function () {
    return view('games.ayo-duduk');
})->name('games.ayo-duduk');

// Route khusus guru yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::post('/teacher/sessions', [
        LearningSessionController::class,
        'store'
    ])->name('teacher.sessions.store');
});

// Route siswa tanpa login, tetapi wajib memiliki token valid
Route::get('/student/play/{token}', [
    LearningSessionController::class,
    'play'
])->name('student.play');
