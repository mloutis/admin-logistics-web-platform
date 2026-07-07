<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RequestingUnitController;
use App\Http\Controllers\API\RoomRequestController;
use App\Http\Controllers\API\ReservationController;
use App\Http\Controllers\API\RoomController;
use App\Http\Controllers\API\RoomTypeController;
use App\Http\Controllers\API\ServiceRequestController;
use App\Http\Controllers\API\ServiceItemController;
use App\Http\Controllers\API\VehicleRequestController;
use App\Http\Controllers\API\VehicleController;
use App\Http\Controllers\API\AgentController;
use App\Http\Controllers\API\VehicleTypeController;
use App\Http\Controllers\API\PurchaseOrderController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\SupplierController;
use App\Http\Controllers\API\DeliveryNoteController;

Route::get('/health', fn () => response()->json(['status' => 'ok']));

Route::apiResource('requesting-units', RequestingUnitController::class);
Route::apiResource('room-requests', RoomRequestController::class);
Route::apiResource('reservations', ReservationController::class);
Route::apiResource('rooms', RoomController::class);
Route::apiResource('room-types', RoomTypeController::class);
Route::apiResource('service-requests', ServiceRequestController::class);
Route::apiResource('service-items', ServiceItemController::class);
Route::apiResource('vehicle-requests', VehicleRequestController::class);
Route::apiResource('vehicles', VehicleController::class);
Route::apiResource('agents', AgentController::class);
Route::apiResource('vehicle-types', VehicleTypeController::class);
Route::apiResource('purchase-orders', PurchaseOrderController::class);
Route::apiResource('invoices', InvoiceController::class);
Route::apiResource('suppliers', SupplierController::class);
Route::apiResource('delivery-notes', DeliveryNoteController::class);
