<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EnrollmentController; // <-- ADD THIS IMPORT
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/batches/{batch}', [HomeController::class, 'show'])->name('batches.show');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->hasRole(['Super Admin', 'Admin/Registrar', 'Cashier'])) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('Student')) {
        return Inertia::render('Dashboard');
    }

    abort(403, 'No assigned role.');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // <-- ADD THIS ENROLLMENT ROUTE
    Route::post('/enroll/{batch}', [EnrollmentController::class, 'store'])->name('enroll.store');
});

require __DIR__.'/auth.php';