<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;


Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return "✅ Connected successfully to the database: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "❌ Not connected: " . $e->getMessage();
    }
});


Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', function () {
    return view('createproduct.create');
});

Route::get('/products', [ProductController::class, 'get'])->name('products.index');

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');


//hna carte //

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add')
    ->middleware('auth');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');

Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');

Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])
    ->name('cart.destroy');



//hna login//
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

//hna client//
Route::get('/client', [ClientController::class, 'getusers'])->name('client.getusers');

//hna signup//
Route::get('/signup', [SignupController::class, 'index']);
Route::post('/signup', [SignupController::class, 'signup'])->name('signup');


Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.show');

