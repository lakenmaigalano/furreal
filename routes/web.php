<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ShelterController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
Route::get('/pets/{pet}', [PetController::class, 'show'])->whereNumber('pet')->name('pets.show');
Route::view('/pet-care', 'pages.pet-care')->name('pet-care');
Route::view('/about-us', 'pages.about-us')->name('about-us');

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Post a pet; owner or admin may edit/delete (rule lives in PetController)
    Route::resource('pets', PetController::class)->except(['index', 'show']);

    // Adoption applications
    Route::get('/pets/{pet}/adopt', [AdoptionController::class, 'create'])->name('adoptions.create');
    Route::post('/pets/{pet}/adopt', [AdoptionController::class, 'store'])->name('adoptions.store');
    Route::delete('/pets/{pet}/adopt', [AdoptionController::class, 'destroy'])->name('adoptions.destroy');
});

// Admin only
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/pets', [PetController::class, 'adminIndex'])->name('pets.index');

    Route::resource('shelters', ShelterController::class);

    Route::get('/adoptions', [AdoptionController::class, 'adminIndex'])->name('adoptions.index');
    Route::patch('/adoptions/{adopter}/{pet}', [AdoptionController::class, 'updateStatus'])
        ->name('adoptions.updateStatus');
});