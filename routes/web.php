<?php

use App\Http\Controllers\Admin\BikeCategoryController;
use App\Http\Controllers\Admin\BikeModelController;
use App\Http\Controllers\Admin\BikeUnitController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BikeCatalogController;
use App\Http\Controllers\Customer\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = \App\Models\BikeCategory::where('status', 'active')->orderBy('name')->get();
    $featuredBikes = \App\Models\BikeModel::with(['category'])
        ->withCount(['units as available_units_count' => function ($query) {
            $query->where('status', 'available');
        }])
        ->activeCatalog()
        ->latest()
        ->take(8)
        ->get();

    return view('home', compact('categories', 'featuredBikes'));
});

Route::get('/bikes', [BikeCatalogController::class, 'index'])->name('bikes.index');
Route::get('/bikes/{bikeModel}', [BikeCatalogController::class, 'show'])->name('bikes.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', function () {
        return view('dashboard.customer');
    })->name('dashboard');
    Route::get('/profile', function () {
        return view('profile.readonly');
    })->name('profile');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/bikes/{bikeModel}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/quote', [BookingController::class, 'quote'])->name('bookings.quote');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/payment-proof', [BookingController::class, 'submitProof'])
        ->middleware('throttle:5,1')
        ->name('bookings.payment-proof.store');
    Route::get('/payments/{payment}/proof', [BookingController::class, 'downloadProof'])->name('payments.proof');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', BikeCategoryController::class)
        ->except(['show', 'destroy']);
    Route::resource('bike-models', BikeModelController::class)
        ->except(['show', 'destroy'])
        ->parameters(['bike-models' => 'bikeModel']);
    Route::resource('bike-units', BikeUnitController::class)
        ->except(['show', 'destroy'])
        ->parameters(['bike-units' => 'bikeUnit']);
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/fulfill', [AdminBookingController::class, 'fulfill'])
        ->name('bookings.fulfill');
    Route::post('/bookings/{booking}/verify-payment', [AdminBookingController::class, 'verify'])
        ->name('bookings.verify-payment');
    Route::post('/bookings/{booking}/reject-payment', [AdminBookingController::class, 'reject'])
        ->name('bookings.reject-payment');
    Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])
        ->name('bookings.cancel');
    Route::get('/payments/{payment}/proof', [AdminBookingController::class, 'downloadProof'])
        ->name('payments.proof');
    Route::get('/payment-history/{history}/proof', [AdminBookingController::class, 'downloadHistoryProof'])
        ->name('payment-history.proof');

    Route::get('/dashboard', function () {
        return view('dashboard.admin');
    })->name('dashboard');
});
