<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\SessionDemoController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('workouts', WorkoutController::class);

    Route::get('/session/set',   [SessionDemoController::class, 'set'])->name('session.set');
    Route::get('/session/get',   [SessionDemoController::class, 'get'])->name('session.get');
    Route::get('/session/unset', [SessionDemoController::class, 'unsetKey'])->name('session.unset');
    Route::get('/session/flush', [SessionDemoController::class, 'flush'])->name('session.flush');
});

Route::get('/theme/{mode}', function (Request $req, string $mode) {
    if (!in_array($mode, ['light','dark'], true)) {
        abort(404);
    }
    // Simpan cookie 30 hari (menit)
    Cookie::queue('theme', $mode, 60 * 24 * 30); // 43200 menit

    return back()->with('success', 'Tema diubah ke '.ucfirst($mode));
})->name('theme.set');
