<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\WithdrawalController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/campaigns', [CampaignController::class, 'index']);
Route::get('/campaigns/{id}', [CampaignController::class, 'show']);
Route::get('/campaigns/{id}/transparency', [WithdrawalController::class, 'transparency']);

// Donasi & Simulasi Pembayaran (Bisa tanpa login / anonim)
Route::post('/campaigns/{id}/donate', [DonationController::class, 'store']);
Route::patch('/donations/{id}/confirm', [DonationController::class, 'confirmPayment']);

// Protected Routes (Wajib bawa Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Manajemen Kategori & Verifikasi Kampanye (Admin)
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::patch('/campaigns/{id}/verify', [CampaignController::class, 'verify']);
    Route::patch('/withdrawals/{id}/approve', [WithdrawalController::class, 'approve']);

    // Galang Dana & Pencairan (Fundraiser)
    Route::post('/campaigns', [CampaignController::class, 'store']);
    Route::post('/campaigns/{id}/withdraw', [WithdrawalController::class, 'store']);
});