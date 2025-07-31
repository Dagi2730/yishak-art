<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/prints-for-fans', function () {
    return Inertia::render('PrintsForFans');
})->name('prints.for.fans');

Route::get('/limited-editions', function () {
    return Inertia::render('LimitedEditions');
})->name('limited.editions');

Route::get('/originals', function () {
    return Inertia::render('Originals');
})->name('originals');

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
