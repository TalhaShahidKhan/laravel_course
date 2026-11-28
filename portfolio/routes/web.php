<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $projects = Project::latest()->get();

    return view('home', ['name' => 'Sumit', 'projects' => $projects]);
});

Route::get('/about', function () {
    return view('about');
});

Route::resource('admin/projects', ProjectController::class)
    ->except(['show'])
    ->middleware('auth.basic');


Route::resource('admin/projects',ProjectController::class)->except(['show']);