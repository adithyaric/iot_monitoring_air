<?php

use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group( function () {
    Route::post('/sensor', [SensorController::class, 'add'])->name('sensor.add');
    Route::patch('/sensor/{id}', [SensorController::class, 'update'])->name('sensor.update');
    Route::delete('/sensor/{id}', [SensorController::class, 'delete'])->name('sensor.delete');
    Route::post('/sensor/assign', [SensorController::class, 'assign'])->name('sensor.assign');
    Route::delete('/sensor/unassign/{id}}', [SensorController::class, 'unassign'])->name('sensor.unassign');
    
    Route::get('/user/{id}/unassign', [SensorController::class, 'getUnassignSensor'])->name('user.unassign');
});

Route::get('/sensor/report', [SensorController::class, 'generateReport'])->name('sensor.report');
Route::get('/sensor-data/{id}', [SensorController::class, 'getSensorData'])->name('sensor.data')->withoutMiddleware("throttle:api");
Route::get('/sensor-data/last/{id}', [SensorController::class, 'getLastData'])->name('sensor.last')->withoutMiddleware("throttle:api");


Route::middleware('guest')->get('/sensor/upload', [SensorController::class, 'uploadData']);
