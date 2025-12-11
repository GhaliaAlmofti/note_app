<?php
use App\Http\Controllers\testcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\subNoteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;



Route::get('/user', function (Request $request) {
    return $request->user();
});

// Route::get('/notes/{id}', [NoteController::class, 'show']);
// Route::get('/notes', [NoteController::class, 'index']);
// Route::post('/notes', [NoteController::class, 'store']);
// Route::put('/notes/{id}', [NoteController::class, 'update']);
// Route::delete('/notes/{id}', [NoteController::class,'destroy']);
// Route::get('/subnotes/{id}', [subNoteController::class, 'show']);
// Route::get('/subnotes', [subNoteController::class, 'index']);
// Route::post('/subnotes', [subNoteController::class, 'store']);
// Route::put('/subnotes/{id}', [subNoteController::class, 'update']);
// Route::delete('/subnotes/{id}', [subNoteController::class,'destroy']);


Route::apiResource('/notes', NoteController::class);
Route::apiResource('/sub-notes', SubNoteController::class);
Route::apiResource('/users', UserController::class);
Route::apiResource('/comments', CommentController::class);