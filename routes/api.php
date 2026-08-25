<?php

use App\Modules\Purchase\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::post('/purchase', [PurchaseController::class, 'purchaseOrder']);
