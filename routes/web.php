<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\socialcontroller;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BranchesController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\CountriesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::get('/admin',[socialcontroller::class, 'index'])->name('admin.create');
Route::get('/admin/edit/{id}',[socialcontroller::class, 'edit'])->name('inquiry.edit');


Route::prefix('admin')->group(function () {
    Route::resource('branches', BranchesController::class);
    Route::resource('countries',CountriesController::class);
    Route::resource('blogs',BlogController::class);
    Route::resource('pages',PageController::class);
    Route::resource('teams',TeamController::class);    
    Route::resource('services', ServicesController::class);
    Route::resource('courses', CoursesController::class);
    Route::resource('contact', ContactController::class);
});



