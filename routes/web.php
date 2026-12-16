<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Check whether the user is still logged in
// Check whether the user is logged in
Route::get('/session-status', function () {

    if (Auth::guard('web')->check()) {
        return response()->json([
            'authenticated' => true
        ]);
    }

    return response()->json([
        'authenticated' => false
    ], 401);
});

// Routes for guests (not logged in)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Routes for logged-in users
Route::middleware('auth')->group(function () {

    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::resource('students', StudentController::class);
});
