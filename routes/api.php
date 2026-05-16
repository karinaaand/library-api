<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\FineSettingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('jwt')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('books', BookController::class);
    Route::apiResource('members', MemberController::class);

    Route::get('fine-settings/current', [FineSettingController::class, 'current']);
    Route::apiResource('fine-settings', FineSettingController::class);

    Route::apiResource('loans', LoanController::class)->except(['update']);
    Route::post('loans/{loan}/return', [LoanController::class, 'returnBook']);

    Route::get('fines', [FineController::class, 'index']);
    Route::get('fines/{fine}', [FineController::class, 'show']);
    Route::post('fines/{fine}/pay', [FineController::class, 'pay']);

    Route::get('reports/summary', [ReportController::class, 'summary']);
});
