<?php

use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\MainController;
use App\Http\Controllers\Admin\ProgramsController;
use Illuminate\Support\Facades\Route;

Route::as('admin.')->prefix('Admin')->middleware(['auth', 'admin'])->group(function () {

    Route::get('Main-Tables', [MainController::class, 'mainTables'])->name('mainTables');
    Route::post('addState', [MainController::class, 'addState'])->name('addState');
    Route::post('deleteState/{id}', [MainController::class, 'deleteState'])->name('deleteState');
    Route::post('addKeyword', [MainController::class, 'addKeyword'])->name('addKeyword');
    Route::post('deleteKeyword/{id}', [MainController::class, 'deleteKeyword'])->name('deleteKeyword');
    Route::post('addStateKeys', [MainController::class, 'addStateKeys'])->name('addStateKeys');
    Route::post('addTrainer', [MainController::class, 'addTrainer'])->name('addTrainer');

    Route::get('Child-Assessment', [AssessmentController::class, 'index'])->name('assessment');
    Route::post('Child-Assessment', [AssessmentController::class, 'addQs']);
    Route::delete('Child-Assessment', [AssessmentController::class, 'deleteQs']);
    Route::post('Child-Assessment-addType', [AssessmentController::class, 'addType'])->name('assessment.addType');

    Route::get('programs', [ProgramsController::class, 'index'])->name('programs');
    Route::get('programs/episodes/{id}', [ProgramsController::class, 'index'])->name('programs.episodes');
    Route::post('addProgram', [ProgramsController::class, 'addProgram'])->name('programs.add');
    Route::post('deleteProgram/{id}', [ProgramsController::class, 'deleteProgram'])->name('programs.delete');
    Route::post('addProgramEpisode/{id}', [ProgramsController::class, 'addprogramEp'])->name('programs.addEp');
    Route::post('deleteProgramEp/{id}', [ProgramsController::class, 'deleteProgramEp'])->name('programs.episode.delete');
    Route::post('addProgramEx/{id}', [ProgramsController::class, 'addProgramEx'])->name('programs.addEx');
    Route::post('deleteProgramEpEx/{id}', [ProgramsController::class, 'deleteProgramEpEx'])->name('programs.episode.Ex.delete');

    Route::get('Courses', [CourseController::class, 'index'])->name('courses');
    Route::post('addCourse', [CourseController::class, 'addCourse'])->name('courses.add');
    Route::post('deleteCourse/{id}', [CourseController::class, 'deleteCourse'])->name('courses.delete');
    Route::post('editCourse/{id}', [CourseController::class, 'editCourse'])->name('courses.edit');

    Route::get('Excersises', [CourseController::class, 'Excersises'])->name('exersises');
    Route::post('Excersises/addListen', [CourseController::class, 'addListen'])->name('exersises.addListen');
    Route::post('Excersises/deleteListen/{id}', [CourseController::class, 'deleteListen'])->name('exersises.deleteListen');
    Route::post('Excersises/addSpeck', [CourseController::class, 'addSpeck'])->name('exersises.addSpeck');
    Route::post('Excersises/deleteSpeck/{id}', [CourseController::class, 'deleteSpeck'])->name('exersises.deleteSpeck');
    Route::post('Excersises/addChoice', [CourseController::class, 'addChoice'])->name('exersises.addChoice');
    Route::post('Excersises/deleteChoice/{id}', [CourseController::class, 'deleteChoice'])->name('exersises.deleteChoice');
    Route::post('Excersises/addText', [CourseController::class, 'addText'])->name('exersises.addText');
    Route::post('Excersises/deleteText/{id}', [CourseController::class, 'deleteText'])->name('exersises.deleteText');

    Route::get('Course-Levels-Exercises/{id}', [CourseController::class, 'courseEx'])->name('courses.exercises');
    Route::post('Course-Levels-Exercises', [CourseController::class, 'addCourseEx'])->name('courses.exercises.add');
    Route::delete('Course-Levels-Exercises/{id}', [CourseController::class, 'deleteCourseEx'])->name('courses.exercises.delete');
    Route::post('Course-Levels-Exercises-Content', [CourseController::class, 'addCourseExContent'])->name('courses.exercises.addContent');
    Route::delete('Course-Levels-Exercises-Content/{id}', [CourseController::class, 'deleteCourseExContent'])->name('courses.exercises.deleteContent');

    Route::get('Messages/{id?}', [MainController::class, 'messages'])->name('messages');
    Route::post('Messages/{id}', [MainController::class, 'sendMessage']);

    Route::get('Statistics', function () {
        return view('admin.statistics');
    })->name('statistics');
});
