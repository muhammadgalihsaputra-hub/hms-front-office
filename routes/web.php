<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontOfficeController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => in_array(auth()->user()->role, ['master', 'admin'], true) ? redirect()->route('fo.index') : view('dashboard'))->name('dashboard');
    Route::get('/', [FrontOfficeController::class, 'index'])->name('fo.index');

    // Dedicated Web Page: Pembayaran & Multiple Settlement
    Route::get('/payments', [FrontOfficeController::class, 'paymentsPage'])->name('fo.payments.index');
    Route::view('/dsr', 'front-office.dsr')->name('fo.dsr.index');

    // Dedicated Web Page: Master Indikator Charge
    Route::get('/charge-indicators', [FrontOfficeController::class, 'chargeIndicatorsPage'])->name('fo.charge-indicators.index');
    Route::post('/charge-indicators', [FrontOfficeController::class, 'storeChargeIndicator'])->name('fo.charge-indicators.store');
    Route::put('/charge-indicators/{chargeIndicator}', [FrontOfficeController::class, 'updateChargeIndicator'])->name('fo.charge-indicators.update');
    Route::delete('/charge-indicators/{chargeIndicator}', [FrontOfficeController::class, 'destroyChargeIndicator'])->name('fo.charge-indicators.destroy');

    // Front Office Operations
    Route::post('/reservations', [FrontOfficeController::class, 'storeReservation'])->name('fo.reservations.store');
    Route::post('/reservations/{reservation}/checkin', [FrontOfficeController::class, 'checkIn'])->name('fo.reservations.checkin');
    Route::post('/reservations/{reservation}/room-move', [FrontOfficeController::class, 'roomMove'])->name('fo.reservations.room-move');
    Route::post('/reservations/{reservation}/extend-stay', [FrontOfficeController::class, 'extendStay'])->name('fo.reservations.extend-stay');
    Route::post('/reservations/{reservation}/folio', [FrontOfficeController::class, 'addFolioItem'])->name('fo.reservations.folio.add');
    Route::post('/reservations/{reservation}/checkout', [FrontOfficeController::class, 'checkout'])->name('fo.reservations.checkout');
    Route::post('/sandbox/reset', [FrontOfficeController::class, 'resetSandbox'])->name('fo.sandbox.reset');
    Route::patch('/rooms/{room}/status', [FrontOfficeController::class, 'updateRoomStatus'])->name('fo.rooms.status');

    // Dynamic Room Types & Rooms
    Route::post('/room-types', [FrontOfficeController::class, 'storeRoomType'])->name('fo.room-types.store');
    Route::put('/room-types/{roomType}', [FrontOfficeController::class, 'updateRoomType'])->name('fo.room-types.update');
    Route::delete('/room-types/{roomType}', [FrontOfficeController::class, 'destroyRoomType'])->name('fo.room-types.destroy');

    Route::post('/rooms', [FrontOfficeController::class, 'storeRoom'])->name('fo.rooms.store');
    Route::put('/rooms/{room}', [FrontOfficeController::class, 'updateRoom'])->name('fo.rooms.update');
    Route::delete('/rooms/{room}', [FrontOfficeController::class, 'destroyRoom'])->name('fo.rooms.destroy');

    // Lecturer Attendance
    Route::post('/lecturer-attendance/checkin', [FrontOfficeController::class, 'lecturerCheckIn'])->name('fo.lecturer.checkin');
    Route::post('/lecturer-attendance/{attendance}/checkout', [FrontOfficeController::class, 'lecturerCheckOut'])->name('fo.lecturer.checkout');
    Route::post('/lecturer-attendance/{attendance}/reopen', [FrontOfficeController::class, 'lecturerReopen'])->name('fo.lecturer.reopen');
    Route::delete('/lecturer-attendance/{attendance}', [FrontOfficeController::class, 'lecturerDestroy'])->name('fo.lecturer.destroy');

    // Dedicated User & Role Management Web Page (Khusus Role MASTER)
    Route::get('/users', [AuthController::class, 'usersIndex'])->name('fo.users.index');
    Route::post('/users', [AuthController::class, 'storeUser'])->name('fo.users.store');
    Route::put('/users/{user}', [AuthController::class, 'updateUser'])->name('fo.users.update');
    Route::delete('/users/{user}', [AuthController::class, 'destroyUser'])->name('fo.users.destroy');
    Route::post('/users/bulk-import', [AuthController::class, 'bulkImportStudents'])->name('fo.users.bulk-import');
    Route::post('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
});
// MODUL HOUSEKEEPING (HK) - TERISOLASI
Route::prefix("hk")->name("hk.")->middleware("auth")->group(function () {
    Route::get("/", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "index"])->name("index");
    Route::patch("/rooms/{room}/status", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "updateRoomStatus"])->name("rooms.status");
    Route::post("/items", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "storeItem"])->name("items.store");
    Route::put("/items/{item}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "updateItem"])->name("items.update");
    Route::delete("/items/{item}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "destroyItem"])->name("items.destroy");
    Route::post("/items/{item}/mutate", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "mutateStock"])->name("items.mutate");
    Route::delete("/stock-logs/{log}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "destroyStockLog"])->name("stock-logs.destroy");
    Route::post("/tasks", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "storeTask"])->name("tasks.store");
    Route::put("/tasks/{task}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "updateTask"])->name("tasks.update");
    Route::delete("/tasks/{task}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "destroyTask"])->name("tasks.destroy");
    Route::post("/reports", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "storeReport"])->name("reports.store");
    Route::put("/reports/{report}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "updateReport"])->name("reports.update");
    Route::patch("/reports/{report}/toggle", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "toggleReportStatus"])->name("reports.toggle");
    Route::delete("/reports/{report}", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "destroyReport"])->name("reports.destroy");
    Route::post("/sandbox/reset", [\App\Http\Controllers\Housekeeping\HousekeepingController::class, "resetSandbox"])->name("sandbox.reset");
});

// Public Instructor Attendance (No Login Required)
Route::get('/attendance', [\App\Http\Controllers\PublicAttendanceController::class, 'index'])->name('attendance.public');
Route::post('/attendance/checkin', [\App\Http\Controllers\PublicAttendanceController::class, 'checkIn'])->name('attendance.public.checkin');
Route::post('/attendance/{attendance}/checkout', [\App\Http\Controllers\PublicAttendanceController::class, 'checkOut'])->name('attendance.public.checkout');
