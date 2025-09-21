<?php

use App\Jobs\GenerateBlogPostsJob;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('test', function () {
    GenerateBlogPostsJob::dispatch();
});
