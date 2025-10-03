<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// REDIRECT ROOT KE LOGIN (bukan ke welcome)
Route::get('/', function () {
    return redirect('/login');
});

// LOGIN ROUTES
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->name('login.post');

// LOGOUT ROUTE
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// DASHBOARD ROUTE
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// USER ROUTES
Route::middleware('auth')->group(function () {
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
});

// HOME REDIRECT
Route::get('/home', function () {
    return redirect('/dashboard');
})->name('home');