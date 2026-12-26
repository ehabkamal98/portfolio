<?php

use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'show'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact');
Route::post('/hit/{action}', [HomeController::class, 'hit'])->whereIn('action', ['whatsapp'])->middleware('throttle:30,1')->name('hit');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [SessionController::class, 'create'])->name('login');
        Route::post('login', [SessionController::class, 'store'])->middleware('throttle:login');
    });

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/messages');
        Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
        Route::get('messages/spam', [MessageController::class, 'index'])->name('messages.spam');
        Route::delete('messages/spam', [MessageController::class, 'clear'])->name('messages.clear');
        Route::resource('messages', MessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('projects', ProjectController::class)->except('show');
    });
});
