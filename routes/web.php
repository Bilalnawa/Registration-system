<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Student Routes
Route::get('student-form', [StudentController::class, 'studentForm'])->name('student.form');
Route::post('save-student-data', [StudentController::class, 'savestudentdata'])->name('student.save');

Route::get('index', [StudentController::class, 'index'])->name('student.index');

Route::get('update-form/{id}', [StudentController::class, 'UpdateRecordForm'])->name('student.edit');
Route::post('update-record-save', [StudentController::class, 'UpdateRecordSave'])->name('student.update');

Route::get('delete/{id}', [StudentController::class, 'delete'])->name('student.delete');