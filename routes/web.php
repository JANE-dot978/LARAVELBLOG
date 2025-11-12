<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BloggerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfileController;

// ------------------------------
// Public routes
// ------------------------------
Route::view('/', 'welcome')->name('welcome');
Route::view('/home', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Public blogs (anyone can view)
// Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
// Route::get('/blog', [BlogController::class, 'index'])->name('blogs.index');
// Public blog page (anyone can view all blogs)
Route::get('/blogs', [BlogController::class, 'publicIndex'])->name('public.blogs.index');
Route::get('/blogs/{id}', [BlogController::class, 'publicShow'])->name('public.blogs.show');




// Dashboard routes (only for bloggers/admins)
// Route::middleware('auth')->group(function () {
//     Route::resource('blogs', BlogController::class)->except(['show']);
//     });

    Route::middleware(['auth', 'blogger'])->prefix('blogger')->group(function () {
    Route::get('/dashboard', [BloggerController::class, 'dashboard'])->name('blogger.dashboard');
    Route::resource('/blogs', BlogController::class)->except(['show']);
});

// Public services (anyone can view)
Route::get('/services', [ServiceController::class, 'index'])->name('public.services');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
// Route::resource('services', ServiceController::class);

// ------------------------------
// Authenticated routes (logged in users only)
// ------------------------------
Route::middleware(['auth'])->group(function () {

    // Shared dashboard (if you want)
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ------------------------------
// Blogger routes (role: blogger)
// ------------------------------
// Route::middleware(['auth', 'role:blogger'])->group(function () {
//     Route::get('/blogger/dashboard', [BloggerController::class, 'dashboard'])->name('blogger.dashboard');
//     Route::resource('/blogger/blogs', BlogController::class)->except(['show']);
// });

// ------------------------------
// Admin routes (role: admin)
// ------------------------------
// Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
//     Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');
//     Route::resource('/services', ServiceController::class);
// });


require __DIR__ . '/auth.php';
// Route::get('/blogs', [BlogController::class, 'publicIndex'])->name('public.blogs.index');
// Route::get('/blogs/{id}', [BlogController::class, 'publicShow'])->name('public.blogs.show');

// Blogger routes
// Route::middleware(['auth', 'blogger'])->prefix('blogger')->group(function () {
//     Route::get('/dashboard', [BloggerController::class, 'dashboard'])->name('blogger.dashboard');
//     Route::resource('/blogs', BlogController::class)->except(['show']);
// });
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('adminn.dashboard'))->name('admin.dashboard');
     Route::resource('services', ServiceController::class)->except(['index']);
});

// Route::middleware(['auth', 'blogger'])->group(function () {
//     Route::get('/blogger/dashboard', [BloggerController::class, 'dashboard'])->name('blogger.dashboard');
//     Route::resource('blogs', BlogController::class);
// });

Route::middleware(['auth', 'blogger'])->prefix('blogger')->group(function () {
    Route::get('/dashboard', [BloggerController::class, 'dashboard'])->name('blogger.dashboard');
    Route::resource('blogs', BlogController::class)->except(['show']);
});

