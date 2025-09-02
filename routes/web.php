<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PayController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ProductController;


use App\Http\Controllers\Company2Controller;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard',[DashboardController::class,'dashboard']);
Route::get('/company/index',[CompanyController::class,'index']);
Route::get('/company2/index',[Company2Controller::class,'index']);
Route::get('/room',[RoomController::class,'index']);
Route::get('/customer',[CustomerController::class,'index']);
Route::get('/pay',[PayController::class,'index']);
Route::get('/user', [UserController::class,'index']);
Route::get('/billing', [BillingController::class,'index']);
Route::get('/print-billing/{billingId}', [BillingController::class, 'printBilling']);
Route::get('/print-invoice/{id}', [BillingController::class, 'printInvoice']);

Route::get('/product', [ProductController::class,'index']);
