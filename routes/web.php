<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;

// Головна сторінка
Route::get('/', [TeacherController::class, 'index'])->name('teachers.index');

// Сторінка викладача (параметр id в URL)
Route::get('/teacher/{id}', [TeacherController::class, 'show'])->name('teachers.show');