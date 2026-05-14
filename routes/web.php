<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GenerateController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', function () {
    return Auth::check()
        ? redirect('/dashboard')
        : redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{id}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
// Route::get('/documents/generate/{id}', [DocumentController::class, 'confirm']);
// Route::post('/documents/generate/{id}', [DocumentController::class, 'generate']);
// Route::get('/documents/generated/{id}', [DocumentController::class, 'success']);
Route::get('/documents/{id}/status', function ($id) {
    return response()->json([
        'status' => \App\Models\Documents::findOrFail($id)->status
    ]);
});
Route::get('/generate', [GenerateController::class, 'index']);
Route::post('/generate', [GenerateController::class, 'generate'])->name('generate.submit');
Route::post('/documents/{id}/activate', [DocumentController::class, 'activate'])->name('documents.activate');




