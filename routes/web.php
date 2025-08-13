<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SharpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PriceController;

Route::get('/', [HomeController::class, 'index']);
//mail route


Route::post('/welcome/booking', [BookingController::class, 'store']);


//Route::get('/dashboard', function () {
   // return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//admin login logic
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/dashboard/form', [AdminDashboardController::class, 'store'])->name('admin.booking-settings.update');
    //pricerange
    Route::post('/dashboard/price', [PriceController::class, 'store'])->name('admin.booking-settings.price');
    Route::delete('/dashboard/price/{id}', [PriceController::class, 'destroy'])->name('admin.booking-settings.del');
   //delete route
   Route::delete('/dashboard/form/{id}', [AdminDashboardController::class, 'destroy'])->name('admin.booking-settings.delete');

});  

//booking logic route




require __DIR__.'/auth.php';
