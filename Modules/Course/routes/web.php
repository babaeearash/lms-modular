<?php

use Illuminate\Support\Facades\Route;
use Modules\Course\app\Http\Controllers\LessonStreamController;
use Modules\Course\app\Livewire\CourseBuilder\CourseDetail;
use Modules\Course\app\Livewire\CourseContent\CourseContentManager;
use Modules\Course\app\Livewire\CoursesList;
use Modules\Course\app\Livewire\CreateCourse;


Route::group(['prefix' => 'dashboard/courses','middleware' => 'auth'], function () {
    Route::get('', CoursesList::class)->name('courses.list');
    Route::get('/create', CreateCourse::class)->name('courses.create');
    Route::get('/course_builder/{course}', CourseDetail::class)->name('course.detail');
    Route::get('/my/{course}', CourseContentManager::class)->name('course.content');
});

Route::get('/lessons/{lesson}/hls/{file}', [LessonStreamController::class, 'stream'])
    ->where('file', '.*')
    ->middleware('auth')
    ->name('lessons.hls');
