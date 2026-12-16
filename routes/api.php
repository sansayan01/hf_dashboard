<?php

use App\Http\Controllers\PublicDonationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Public Donations (hforg.in/donate)
|--------------------------------------------------------------------------
| Used by the static hforg.in website. No auth; throttled + signature-verified.
*/

Route::post('/donations/order', [PublicDonationController::class, 'order'])->middleware('throttle:5,1');
Route::post('/donations/verify', [PublicDonationController::class, 'verify'])->middleware('throttle:10,1');
