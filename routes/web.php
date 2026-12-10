<?php

use App\Http\Controllers\AcademicController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('students.index'));

Route::get('/students', [AcademicController::class, 'index'])->name('students.index');
Route::get('/students/create', [AcademicController::class, 'create'])->name('students.create');
Route::post('/students', [AcademicController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [AcademicController::class, 'show'])->name('students.show');
Route::post('/students/{student}/records', [AcademicController::class, 'addRecord'])->name('students.records.store');
Route::post('/students/{student}/send-warning', [AcademicController::class, 'sendWarning'])->name('students.warning.send');
