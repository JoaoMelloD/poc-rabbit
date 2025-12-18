<?php

use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/teste' , function () {
    SendEmailJob::dispatch('jojimello@gmail.com');
});
