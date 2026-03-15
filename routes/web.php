<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\DeadlineController;
use App\Http\Controllers\ProgressController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('projects', ProjectController::class);
Route::resource('tasks', TaskController::class);
Route::resource('team-members', TeamMemberController::class);
Route::resource('deadlines', DeadlineController::class);
Route::resource('progress', ProgressController::class);
//Route::get('/progress', [ProgressController::class, 'index'])
     //->name('progress.index');

require __DIR__.'/auth.php';
