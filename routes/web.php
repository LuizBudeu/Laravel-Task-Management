<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('tasks.index');
})->name('home');

Route::resource('tasks', TaskController::class)->except(['create', 'edit', 'show']);
Route::resource('projects', ProjectController::class)->only(['index', 'store', 'update', 'destroy']);

Route::post('/tasks/reorder', [TaskController::class,'reorder'])->name('tasks.reorder');


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
