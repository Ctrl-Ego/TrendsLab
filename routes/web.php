<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//This route is for Viewing Blade or Design
Route::get('/crop_pagination', [App\Http\Controllers\CropManagementController::class, 'crop_pagination']);
Route::post('/store_crops', [App\Http\Controllers\CropManagementController::class, 'store_crops']);

// Student CRUD routes
Route::resource('students', StudentController::class)->only(['index', 'store', 'update', 'destroy']);

// Legacy student pagination route (redirects to the students resource)
Route::get('/student_pagination', function () {
    return redirect()->route('students.index');
});
