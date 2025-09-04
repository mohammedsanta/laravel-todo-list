<?php

use App\Http\Controllers\TasksController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/tasks', function () {
    return view('home',['tasks' => Task::all() ]);
})->name('tasks');

Route::get('/tasks/all',[TasksController::class, 'index']);
Route::put('/tasks/{task}/toggle-complete', [TasksController::class, 'toggleCompleteTask'])->name('tasks.toggle-complete');
Route::get('/task/{id}',[TasksController::class, 'show'])->name('task.show');
Route::get('/task/{id}/edit',[TasksController::class, 'edit'])->name('task.edit');
Route::get('/tasks/create',[TasksController::class, 'create'])->name('task.create');
Route::post('/task/store',[TasksController::class, 'store'])->name('tasks.store');
Route::put('/task/update/{id}',[TasksController::class, 'update'])->name('task.update');
Route::delete('/task/delete/{id}', [TasksController::class, 'destroy'])->name('task.delete');