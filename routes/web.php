<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\TrukerController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\PakageController;
use App\Http\Controllers\TrackingController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pakage/por-camionero/{truker}', [PakageController::class, 'porTruker'])->name('pakage.porTruker');
Route::get('/pakage/por-cliente/{client}', [PakageController::class, 'porClient'])->name('pakage.porClient');
Route::get('/truck/completo', [TruckController::class, 'completo'])->name('truck.completo');

Route::resource('client', ClientController::class);
Route::resource('province', ProvinceController::class);
Route::resource('truker', TrukerController::class);
Route::resource('truck', TruckController::class);
Route::resource('warehouse', WarehouseController::class);
Route::resource('pakage', PakageController::class);
Route::resource('tracking', TrackingController::class);