<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\TaskController;

// Boards
Route::get('/', [BoardController::class, 'index'])->name('boards.index');
Route::post('/boards', [BoardController::class, 'store'])->name('boards.store');
Route::get('/board/{board}', [BoardController::class, 'show'])->name('boards.show');
Route::delete('/board/{board}', [BoardController::class, 'destroy'])->name('boards.destroy');

// Tasks
Route::post('/board/{board}/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/board/{board}/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/board/{board}/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
Route::post('/board/{board}/tasks/{task}/move', [TaskController::class, 'moveStatus'])->name('tasks.move');