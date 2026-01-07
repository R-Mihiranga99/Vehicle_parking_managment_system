<?php



use App\Http\Controllers\ParkingController;
use Illuminate\Support\Facades\Route;




Route::get('/', [ParkingController::class, 'index'])->name('parkings.index');
Route::post('/parkings', [ParkingController::class, 'store'])->name('parkings.store');
Route::get('/parkings/{parking}/edit', [ParkingController::class, 'edit'])->name('parkings.edit');
Route::put('/parkings/{parking}', [ParkingController::class, 'update'])->name('parkings.update');
Route::post('/parkings/{parking}/checkout', [ParkingController::class, 'checkout'])->name('parkings.checkout');
Route::delete('/parkings/{parking}', [ParkingController::class, 'destroy'])->name('parkings.destroy');
Route::get('/history', [ParkingController::class, 'history'])->name('parkings.history');
