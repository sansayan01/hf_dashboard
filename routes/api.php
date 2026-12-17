<?php

use App\Http\Controllers\PublicDonationController;
use App\Http\Controllers\PublicMembershipController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Public Donations (hforg.in/donate)
|--------------------------------------------------------------------------
| Used by the static hforg.in website. No auth; throttled + signature-verified.
*/

Route::post('/donations/order', [PublicDonationController::class, 'order'])->middleware('throttle:5,1');
Route::post('/donations/verify', [PublicDonationController::class, 'verify'])->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| API Routes — Public Membership (hforg.in/membership/apply)
|--------------------------------------------------------------------------
| Fixed ₹200 fee decided server-side; payment is signature-verified and
| the member + card email are created by the finalizer (also webhook-safe).
*/

Route::post('/membership/order', [PublicMembershipController::class, 'order'])->middleware('throttle:5,1');
Route::post('/membership/verify', [PublicMembershipController::class, 'verify'])->middleware('throttle:10,1');
