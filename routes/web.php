<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// Halaman Home (semua orang bisa lihat)
Route::get('/', function () {
    $products = \App\Models\Product::latest()->take(8)->get();
    return view('home', compact('products'));
})->name('home');

// Halaman Produk publik
Route::get('/produk', function () {
    $products = \App\Models\Product::latest()->get();
    return view('products.index', compact('products'));
})->name('produk');

Route::get('/produk/{product}', function (\App\Models\Product $product) {
    return view('products.show', compact('product'));
})->name('produk.show');

// Auth
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// Dashboard Admin (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalProducts = \App\Models\Product::count();
        $totalUsers    = \App\Models\User::count();
        $products      = \App\Models\Product::latest()->take(5)->get();
        return view('dashboard', compact('totalProducts', 'totalUsers', 'products'));
    })->name('dashboard');

    Route::resource('products', ProductController::class);
});