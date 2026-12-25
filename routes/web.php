<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/teachers');

Route::get('/teachers/{teacher}/delete', [TeacherController::class, 'delete'])
    ->name('teachers.delete');

Route::resource('teachers', TeacherController::class)->except('show');
