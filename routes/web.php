<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;

Route::view('/', 'app');

Route::group(['prefix' => 'tarefas', 'as' => 'tasks.'], function () {
    Route::get('/', [TaskController::class, 'index'])->name('index');
});
