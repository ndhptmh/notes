<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,NoteController,NoteCommentController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('home', [NoteController::class, 'dashboard'])->name('home');
    Route::get('notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::get('notes/table', [NoteController::class, 'table'])->name('notes.table');
    Route::post('notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('notes/{note:id}/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('notes/{note:id}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('notes/{note:id}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::get('notes/{note:slug}', [NoteController::class, 'show'])
        ->middleware('check.note') // middleware untuk akses private/share/public
        ->name('notes.show');

    Route::post('comments/{id}', [NoteCommentController::class, 'store'])->name('notes.comments.store');
    Route::put('comments/{noteComment}', [NoteCommentController::class, 'update'])->name('notes.comments.update');
    Route::delete('comments/{noteComment}', [NoteCommentController::class, 'destroy'])->name('notes.comments.destroy');
    Route::post('comments/reply/{id}', [NoteCommentController::class, 'storeReply'])->name('notes.comments.reply.store');

});

