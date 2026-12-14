<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index'])->name('index');

Route::group(['prefix' => 'tarefas', 'as' => 'tasks.'], function () {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/listar', [TaskController::class, 'list'])->name('list');
    Route::post('/', [TaskController::class, 'store'])->name('store');
});
