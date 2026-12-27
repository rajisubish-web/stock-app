<?php
// routes/web.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SalesmanController;
use App\Http\Middleware\EnsureCompanyActive;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', EnsureCompanyActive::class])->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports/{type}', [ReportController::class, 'show'])
        ->whereIn('type', ['stock', 'daily', 'balance'])->name('reports');

    Route::resources([
        'products' => ProductController::class,
        'salesmen' => SalesmanController::class,
        'purchases' => PurchaseController::class,
        'sales' => SaleController::class,
        'payments' => PaymentController::class,
    ], ['except' => ['show']]);
});
