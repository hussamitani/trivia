<?php

use App\Filament\Resources\Quizzes\QuizResource;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', function () {
    return redirect(QuizResource::getUrl());
})->name('login');

Route::get('quizzes', [QuizController::class, 'index']);
Route::get('quizzes/{quiz}/attempt', [AttemptController::class, 'new'])->middleware('auth')->name('quiz.attempt');
Route::get('attempt/{attempt}', [AttemptController::class, 'view'])->middleware('auth')->name('attempt.view');
Route::get('profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile');

Route::post('logout', function (Request $request) {
    Auth::guard()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');
