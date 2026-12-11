<?php

use App\Http\Controllers\FrontOfficeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontOfficeController::class, 'index'])->name('fo.index');
Route::post('/reservations', [FrontOfficeController::class, 'storeReservation'])->name('fo.reservations.store');
Route::post('/reservations/{reservation}/checkin', [FrontOfficeController::class, 'checkIn'])->name('fo.reservations.checkin');
Route::post('/reservations/{reservation}/room-move', [FrontOfficeController::class, 'roomMove'])->name('fo.reservations.room-move');
Route::post('/reservations/{reservation}/extend-stay', [FrontOfficeController::class, 'extendStay'])->name('fo.reservations.extend-stay');
Route::post('/reservations/{reservation}/folio', [FrontOfficeController::class, 'addFolioItem'])->name('fo.reservations.folio.add');
Route::post('/reservations/{reservation}/checkout', [FrontOfficeController::class, 'checkout'])->name('fo.reservations.checkout');
Route::post('/sandbox/reset', [FrontOfficeController::class, 'resetSandbox'])->name('fo.sandbox.reset');
Route::patch('/rooms/{room}/status', [FrontOfficeController::class, 'updateRoomStatus'])->name('fo.rooms.status');
