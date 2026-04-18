<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\LayupController;
use App\Http\Controllers\Api\LayerController;

// Suppliers
Route::apiResource('suppliers', SupplierController::class);

// Layups nested under Supplier
Route::apiResource('suppliers.layups', LayupController::class);

// Layers nested under Supplier > Layup
Route::apiResource('suppliers.layups.layers', LayerController::class);

// Import / Export
Route::get('suppliers/{supplier}/export', [App\Http\Controllers\Api\ImportExportController::class, 'export']);
Route::post('suppliers/{supplier}/import', [App\Http\Controllers\Api\ImportExportController::class, 'import']);
Route::post('suppliers/{supplier}/resolve-conflict', [App\Http\Controllers\Api\ImportExportController::class, 'resolveConflict']);