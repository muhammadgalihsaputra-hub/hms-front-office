<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontOfficeController;
use Illuminate\Support\Facades\Route;

// Auth Routes (Guest)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected HMS Application Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [FrontOfficeController::class, 'index'])->name('fo.index');

    // Front Office Operations
    Route::post('/reservations', [FrontOfficeController::class, 'storeReservation'])->name('fo.reservations.store');
    Route::post('/reservations/{reservation}/checkin', [FrontOfficeController::class, 'checkIn'])->name('fo.reservations.checkin');
    Route::post('/reservations/{reservation}/room-move', [FrontOfficeController::class, 'roomMove'])->name('fo.reservations.room-move');
    Route::post('/reservations/{reservation}/extend-stay', [FrontOfficeController::class, 'extendStay'])->name('fo.reservations.extend-stay');
    Route::post('/reservations/{reservation}/folio', [FrontOfficeController::class, 'addFolioItem'])->name('fo.reservations.folio.add');
    Route::post('/reservations/{reservation}/checkout', [FrontOfficeController::class, 'checkout'])->name('fo.reservations.checkout');
    Route::post('/sandbox/reset', [FrontOfficeController::class, 'resetSandbox'])->name('fo.sandbox.reset');
    Route::patch('/rooms/{room}/status', [FrontOfficeController::class, 'updateRoomStatus'])->name('fo.rooms.status');

    // Lecturer Attendance (Check-In & Check-Out Mengajar Dosen)
    Route::post('/lecturer-attendance/checkin', [FrontOfficeController::class, 'lecturerCheckIn'])->name('fo.lecturer.checkin');
    Route::post('/lecturer-attendance/{attendance}/checkout', [FrontOfficeController::class, 'lecturerCheckOut'])->name('fo.lecturer.checkout');

    // Dynamic CRUD Room Types & Rooms
    Route::post('/room-types', [FrontOfficeController::class, 'storeRoomType'])->name('fo.room-types.store');
    Route::put('/room-types/{roomType}', [FrontOfficeController::class, 'updateRoomType'])->name('fo.room-types.update');
    Route::delete('/room-types/{roomType}', [FrontOfficeController::class, 'destroyRoomType'])->name('fo.room-types.destroy');

    Route::post('/rooms', [FrontOfficeController::class, 'storeRoom'])->name('fo.rooms.store');
    Route::put('/rooms/{room}', [FrontOfficeController::class, 'updateRoom'])->name('fo.rooms.update');
    Route::delete('/rooms/{room}', [FrontOfficeController::class, 'destroyRoom'])->name('fo.rooms.destroy');

    // User & Role Management (CRUD Users)
    Route::post('/users', [AuthController::class, 'storeUser'])->name('fo.users.store');
    Route::put('/users/{user}', [AuthController::class, 'updateUser'])->name('fo.users.update');
    Route::delete('/users/{user}', [AuthController::class, 'destroyUser'])->name('fo.users.destroy');
});