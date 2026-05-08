<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/capteurs', [DashboardController::class, 'capteurs']);
Route::get('/alertes', [DashboardController::class, 'alertes']);
Route::get('/rapports', [DashboardController::class, 'rapports']);
Route::get('/roi', [DashboardController::class, 'roi']);
Route::post('/alertes/{id}/resolve', [DashboardController::class, 'resolve']);
