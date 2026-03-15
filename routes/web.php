<?php

use App\Http\Controllers\CoffeController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

// Redirect home to login
Route::get('/', function () {
    return redirect('/login');
});
// Register
Route::get('/register', [CoffeController::class, 'registerForm'])->name('register.form');
Route::post('/register', [CoffeController::class, 'register'])->name('register');
// Login
Route::get('/login', [CoffeController::class, 'loginForm'])->name('login');
Route::post('/login', [CoffeController::class, 'login']);
// Client homepage
Route::get('/client/homepage', function () {
    return view('client.homepage');
})->name('client.home');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard.index');
      Route::resource('categories', CoffeController::class);

});
Route::get('/menu', [CoffeController::class, 'index'])->name('menu');
Route::get('/about', [CoffeController::class, 'aboutus'])->name('about');
Route::get('/location', [CoffeController::class, 'location'])->name('location');
Route::get('/contact', [CoffeController::class, 'contact'])->name('contact');

// Optional: For handling the form submission
Route::post('/contact', [CoffeController::class, 'sendContact'])->name('contact.send');
Route::post('/logout', [CoffeController::class, 'logout'])->name('logout');

