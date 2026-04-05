<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InPController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectApplicationController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
})->middleware(['guest']);

Route::get('/inp', function () {
    return view('inp');
})->middleware(['auth', 'verified'])->name('inp');


// industry partners
Route::middleware(['auth', 'inp'])->group(function () {
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('project_create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('project_edit');
    Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');
});

// students
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/apply/{project}', [ProjectApplicationController:: class, 'applyForm'])->name('apply_form');
    Route::post('/apply/{project}', [ProjectApplicationController:: class, 'store'])->name('apply.store');
    Route::get('/student_detail/{id}', [StudentController::class, 'studentdetails'])->name('student_detail');
    
});

//teacher

Route::middleware(['auth', 'teacher'])->group(function () {
    Route::post('/teacher/approve-inp/{id}', [TeacherController::class, 'approveInP'])->name('teacher.approve-inp');
    Route::get('/student_list', [TeacherController::class, 'studentlist'])->name('student_list');
    Route::get('/student_details/{id}', [TeacherController::class, 'studentdetails'])->name('student_details');
});
//users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('inp', InPController::class);
    Route::get('/projects-list', [ProjectController::class, 'projectsList'])->name('projects_list');
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('project_details');
    Route::get('/inp_details', [InPController::class, 'get'])->name('inp_details');
    
});

require __DIR__.'/auth.php';
