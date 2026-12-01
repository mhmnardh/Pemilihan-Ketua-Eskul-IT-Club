<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kandidat', [CandidateController::class, 'index'])->name('candidates.index');
Route::get('/hasil', [ResultController::class, 'index'])->name('results.index');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::post('/suara/{candidate}', [VoteController::class, 'store'])
    ->middleware(['auth', 'voter', 'throttle:10,1'])
    ->name('votes.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/kandidat', [AdminController::class, 'storeCandidate'])->name('candidates.store');
    Route::put('/kandidat/{candidate}', [AdminController::class, 'updateCandidate'])->name('candidates.update');
    Route::delete('/kandidat/{candidate}', [AdminController::class, 'destroyCandidate'])->name('candidates.destroy');
    Route::post('/pemilih', [AdminController::class, 'storeVoter'])->name('voters.store');
    Route::put('/pengaturan', [AdminController::class, 'updateElection'])->name('election.update');
});
