<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('blogs')->controller(BlogController::class)->name('blogs.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{blog}', 'show')->name('show');
});
