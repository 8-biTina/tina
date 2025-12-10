<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route for the Home/Welcome page
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// Route for the Shop/Products page
Route::get('/shop', function () {
    return Inertia::render('Products');
})->name('shop');

// Route for the About Us page
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

// Route for the Contact Us page
Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

// A catch-all for any other basic auth routes if needed, pointing to home
Route::get('/dashboard', function () {
    return Inertia::render('Welcome');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
