<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/canteen', function () {
    return view('canteen.index');
});
Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy']);
Route::delete('/inventory/{id}', [ProductController::class, 'destroy']);
Route::get('/inventory/{id}/details', [ProductController::class, 'details']);
Route::get('/suppliers/{id}', [SupplierController::class, 'show']);
Route::get('/inventory/{id}/manage', [ProductController::class, 'edit']);
Route::put('/inventory/{id}', [ProductController::class, 'update']);
Route::get('/deliveries', [StockController::class, 'create']);
Route::post('/deliveries', [StockController::class, 'store']);
Route::get('/suppliers', [SupplierController::class, 'index']);
Route::post('/suppliers', [SupplierController::class, 'store']);
Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
Route::get('/inventory', [ProductController::class, 'index']);
Route::post('/inventory', [ProductController::class, 'store']);
Route::get('/inventory', [ProductController::class, 'index'])->name('inventory.index');
Route::get('/inventory/{id}', [ProductController::class, 'show'])->name('inventory.show');
Route::get('/', [StockEntryController::class, 'index']);
Route::get('/stock', [StockEntryController::class, 'index']);
Route::post('/stock', [StockEntryController::class, 'store']);
Route::get('/stock/{id}/edit', [StockEntryController::class, 'edit']); 
Route::put('/stock/{id}', [StockEntryController::class, 'update']);   
Route::delete('/stock/{id}', [StockEntryController::class, 'destroy']);