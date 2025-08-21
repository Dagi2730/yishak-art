<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Pages
Route::get('/', fn () => Inertia::render('Home'))->name('home');
Route::get('/prints-for-fans', fn () => Inertia::render('PrintsForFans'))->name('prints.for.fans');
Route::get('/limited-editions', fn () => Inertia::render('LimitedEditions'))->name('limited.editions');
Route::get('/originals', fn () => Inertia::render('Originals'))->name('originals');
Route::get('/about', fn () => Inertia::render('About'))->name('about');
Route::get('/contact', fn () => Inertia::render('Contact'))->name('contact');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

// Admin Pages
Route::get('/admin/dashboard', fn () => Inertia::render('Admin/Dashboard'))->name('admin.dashboard');
Route::get('/admin/manage-edit-artworks', fn () => Inertia::render('Admin/ManageEditArtworks'))->name('admin.manage.edit.artworks');
Route::get('/admin/add-artwork', fn () => Inertia::render('Admin/AddArtwork'))->name('admin.add.artwork');
Route::get('/admin/orders', fn () => Inertia::render('Admin/Orders'))->name('admin.orders');
Route::get('/admin/manage-contacts', fn () => Inertia::render('Admin/ManageContacts'))->name('admin.manage.contacts');
Route::get('/admin/users', fn () => Inertia::render('Admin/Users'))->name('admin.users');

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
