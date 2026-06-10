<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\WebAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/home', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard.index');
        }

        if ($role === 'seller') {
            return redirect()->route('seller.products.index');
        }

        abort(403, 'Forbidden.');
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard.index');
    })->name('admin.dashboard.index');

    Route::get('/admin/users', function () {
        return view('admin.users.index');
    })->name('admin.users.index');
});

Route::middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/seller/products', function () {
        return view('seller.products.index');
    })->name('seller.products.index');

    Route::get('/seller/orders', function () {
        return view('seller.orders.index');
    })->name('seller.orders.index');

    Route::get('/seller/chat', function () {
        return view('seller.chat.index');
    })->name('seller.chat.index');

    Route::get('/seller/reviews', function () {
        return view('seller.reviews.index');
    })->name('seller.reviews.index');
});
