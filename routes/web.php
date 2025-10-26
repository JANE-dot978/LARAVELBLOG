<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ServiceController;

// ----------------------------------------------------------
// 🌍 PUBLIC ROUTES (Visible to everyone)
// ----------------------------------------------------------

Route::get('/', fn() => view('welcome'))->name('welcome');
Route::get('/home', fn() => view('home'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');

// 📰 Blog Page
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// 💼 Public Services Page (frontend view)
Route::get('/services', [ServiceController::class, 'index'])->name('public.services');


// ----------------------------------------------------------
// 🔒 AUTHENTICATED (ADMIN) ROUTES
// ----------------------------------------------------------

Route::middleware(['auth'])->group(function () {

    // 🧭 Dashboard (after login)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 🛠️ Admin Service Management (CRUD)
    Route::prefix('admin')->group(function () {
        // This generates routes like:
        // GET /admin/services          → index
        // GET /admin/services/create   → create
        // POST /admin/services         → store
        // GET /admin/services/{id}/edit → edit
        // PUT /admin/services/{id}     → update
        // DELETE /admin/services/{id}  → destroy
        Route::resource('services', ServiceController::class);
    });

    // 👤 Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
