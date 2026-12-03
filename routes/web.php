<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');
Route::view('/pet-care', 'pages.pet-care')->name('pet-care');
Route::view('/about-us', 'pages.about-us')->name('about-us');
// Guest-only pages
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated pages
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/pets/{pet}/adopt', [AdoptionController::class, 'store'])
        ->name('adoptions.store');
});
// Authenticated pages
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Adoption application
    Route::get('/pets/{pet}/adopt', [AdoptionController::class, 'create'])
        ->name('adoptions.create');

    Route::post('/pets/{pet}/adopt', [AdoptionController::class, 'store'])
        ->name('adoptions.store');

});

// Admin pages
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->name('admin.dashboard');    

    Route::get('/admin/pets', [PetController::class, 'adminIndex'])
    ->name('admin.pets.index');

    Route::resource('admin/pets', PetController::class)
        ->except(['index', 'show'])
        ->names('admin.pets');

    Route::resource('admin/shelters', ShelterController::class)
        ->names('admin.shelters');
    // Adoption Applications
    Route::get('/admin/adoptions', [AdoptionController::class, 'adminIndex'])
        ->name('admin.adoptions.index');

    Route::patch('/admin/adoptions/{adopter}/{pet}', [AdoptionController::class, 'updateStatus'])
        ->name('admin.adoptions.updateStatus');    
});