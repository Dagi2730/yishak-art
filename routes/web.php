<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Inertia\Inertia;

// ---------------------
// Public Pages
// ---------------------
Route::get('/', fn () => Inertia::render('Home'))->name('home');
Route::get('/prints-for-fans', fn () => Inertia::render('PrintsForFans'))->name('prints.for.fans');
Route::get('/limited-editions', fn () => Inertia::render('LimitedEditions'))->name('limited.editions');
Route::get('/originals', fn () => Inertia::render('Originals'))->name('originals');
Route::get('/about', fn () => Inertia::render('About'))->name('about');
Route::get('/contact', fn () => Inertia::render('Contact'))->name('contact');

// ---------------------
// Protected User Pages
// ---------------------
// Require verified email for protected user pages
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', fn () => Inertia::render('User/Home'))->name('user.home');
});

// ---------------------
// Protected Admin Pages
// ---------------------
// Strictly private admin area
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin', fn () => redirect()->route('admin.dashboard'))->name('admin.root');
    Route::get('/admin/dashboard', fn () => Inertia::render('Admin/Dashboard'))->name('admin.dashboard');
    Route::get('/admin/manage-edit-artworks', fn () => Inertia::render('Admin/ManageEditArtworks'))->name('admin.manage.edit.artworks');
    Route::get('/admin/add-artwork', fn () => Inertia::render('Admin/AddArtwork'))->name('admin.add.artwork');
    Route::get('/admin/orders', fn () => Inertia::render('Admin/Orders'))->name('admin.orders');
    Route::get('/admin/manage-contacts', fn () => Inertia::render('Admin/ManageContacts'))->name('admin.manage.contacts');
    Route::get('/admin/users', fn () => Inertia::render('Admin/Users'))->name('admin.users');
});

// Dev-only: force login as admin and redirect to dashboard
if (app()->environment('local')) {
    Route::get('/admin/force', function () {
        $admin = Admin::where('email', 'yishak@gmail.com')->first();
        if ($admin) {
            Auth::guard('admin')->login($admin);
            request()->session()->regenerate();
        }
        return redirect()->route('admin.dashboard');
    })->name('admin.force');
}

// Authentication routes (login, register, email verification, password reset)
require __DIR__.'/auth.php';
