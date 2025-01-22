<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SpudController;
use App\Http\Controllers\StealController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'show'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Route::get('/giant', [GiantController::class, 'show']);
/*
Route::get('/giant', function () {
    return view('giant');
})->middleware(['auth', 'verified'])->name('giant');
*/
Route::get('/spud', [SpudController::class, 'show'])->middleware(['auth', 'verified'])->name('spud');
Route::post('/spud', [SpudController::class, 'create'])->middleware(['auth', 'verified'])->name('spud');
Route::get('/steal', [StealController::class, 'show'])->middleware(['auth', 'verified'])->name('steal');
Route::post('/steal', [StealController::class, 'create'])->middleware(['auth', 'verified'])->name('steal');

Route::get('/showResult/{surveyResponse_id}', [ResponseController::class, 'showResult'])->middleware(['auth', 'verified'])->name('result');

/*
Route::resource('giant', ChirpController::class)
    ->only(['index', 'store', 'edit', 'update', 'destroy']);

//->middleware(['auth', 'verified'])->name('dashboard');
*/
require __DIR__.'/auth.php';
