<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\LayerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/suppliers/export-all', [SupplierController::class, 'exportAll'])
    ->name('suppliers.exportAll');
    
    Route::resource('suppliers', SupplierController::class);
    Route::resource('suppliers.layups', LayupController::class);
    Route::resource('suppliers.layups.layers', LayerController::class);

    Route::get('/suppliers/{supplier}/export', [SupplierController::class, 'export'])
        ->name('suppliers.export');

    Route::post('/suppliers/{supplier}/import', [SupplierController::class, 'import'])
        ->name('suppliers.import');

    Route::post('/suppliers/{supplier}/import-csv', [SupplierController::class, 'importCsv'])
    ->name('suppliers.importCsv');
});

require __DIR__.'/auth.php';