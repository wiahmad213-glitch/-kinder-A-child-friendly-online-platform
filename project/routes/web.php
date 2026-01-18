<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'child'])->group(
    function () {
        Route::get('Childrens-Programs', [ProgramController::class, 'index'])->name('programs');
        Route::get('Childrens-Program/{id}/{ep?}', [ProgramController::class, 'program'])->name('program');
        Route::get('addProgramToFav/{id}', [ProgramController::class, 'addProgramToFav'])->name('addProgramToFav');
        Route::get('answerProgramEpisodeQs/{id}/{state}', [ProgramController::class, 'answerProgramEpisodeQs'])->name('answerProgramEpisodeQs');

        Route::get('Courses/{category?}', [CourseController::class, 'index'])->name('courses');
        Route::get('Course/{id}', [CourseController::class, 'course'])->name('course');
        Route::get('Course/{id}/Levels/{level?}', [CourseController::class, 'start_course'])->name('course.start');
        Route::get('Course/StartExercise/{id}', [CourseController::class, 'course_exercise'])->name('course.exercise');
        Route::get('getExercise/{id}', [CourseController::class, 'getExercise'])->name('course.getExercise');
        Route::get('answerQS/{id}/{answer}', [CourseController::class, 'answerQS'])->name('course.answerQS');
    }
);


Route::get('/Assessment', function () {
    return view('assessment');
})->name('assessment');

Route::get('/Profile', function () {
    return view(view: 'profile');
})->name('profile');



Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('guest');

Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('register', [HomeController::class, 'register'])->name('register')->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/empty', function () {
    return view('layouts.empty');
});

Route::get('/test', function () {
    dd(Auth::check());
});

include('admin.php');
