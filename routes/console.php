<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//guest routes
Route::get('/about', function () {
    return view('guest.about');
})->name('about');
Route::get('/services', function () {
    return view('guest.services');
})->name('services');

Route::get('/home', function () {
    return view('guest.home');
})->name('home');
Route::get('/prices', function () {
    return view('guest.prices');
})->name('prices');
Route::get('/FAQs', function () {
    return view('guest.FAQs');
})->name('FAQs');