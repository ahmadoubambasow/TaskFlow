<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

// Route CRUD
Route::resource('tasks', TaskController::class);

// Route pour marquer comme terminé
Route::patch('tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
