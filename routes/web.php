<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitationController;

Route::get('/', [InvitationController::class, 'home']);
Route::get('/create', [InvitationController::class, 'create']);
Route::post('/create', [InvitationController::class, 'store']);
Route::get('/invite/{slug}', [InvitationController::class, 'show']);