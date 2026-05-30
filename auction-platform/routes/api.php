<?php

use App\Http\Controllers\Api\V1\Admin\AnalyticsController;
use App\Http\Controllers\Api\V1\Admin\EnchereController as AdminEnchereController;
use App\Http\Controllers\Api\V1\Admin\RapportController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AvisController;
use App\Http\Controllers\Api\V1\CategorieController;
use App\Http\Controllers\Api\V1\EnchereController;
use App\Http\Controllers\Api\V1\LitigeController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OffreController;
use App\Http\Controllers\Api\V1\TableauBordController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
            Route::put('/profile', [AuthController::class, 'updateProfile']);
        });
    });

    Route::get('/encheres', [EnchereController::class, 'index']);
    Route::get('/encheres/{enchere}', [EnchereController::class, 'show']);
    Route::get('/encheres/{enchere}/avis', [AvisController::class, 'index']);
    Route::get('/encheres/{enchere}/offres', [OffreController::class, 'index']);
    Route::get('/vendeurs/{vendeur}/avis', [AvisController::class, 'vendeurAvis']);
    Route::get('/categories', [CategorieController::class, 'index']);
    Route::get('/categories/{categorie}', [CategorieController::class, 'show']);

    Route::middleware(['auth:sanctum', 'active'])->group(function () {

        Route::middleware('role:vendeur')->group(function () {
            Route::post('/encheres', [EnchereController::class, 'store']);
            Route::get('/encheres/mes-encheres', [EnchereController::class, 'mesEncheres']);
        });

        Route::put('/encheres/{enchere}', [EnchereController::class, 'update']);
        Route::delete('/encheres/{enchere}', [EnchereController::class, 'destroy']);

        Route::middleware('role:acheteur')->group(function () {
            Route::post('/encheres/{enchere}/bid', [OffreController::class, 'store']);
            Route::post('/encheres/{enchere}/avis', [AvisController::class, 'store']);
            Route::post('/litiges', [LitigeController::class, 'store']);
        });

        Route::delete('/avis/{avi}', [AvisController::class, 'destroy']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

        Route::get('/mes-litiges', [LitigeController::class, 'mesLitiges']);
        Route::get('/litiges/{litige}', [LitigeController::class, 'show']);

        Route::get('/tableau-bord', [TableauBordController::class, 'index']);
        Route::get('/tableau-bord/mes-offres', [TableauBordController::class, 'mesOffres']);
        Route::get('/tableau-bord/gagne', [TableauBordController::class, 'gagne']);

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/users', [UserController::class, 'index']);
            Route::get('/users/{user}', [UserController::class, 'show']);
            Route::patch('/users/{user}/block', [UserController::class, 'block']);
            Route::delete('/users/{user}', [UserController::class, 'destroy']);

            Route::put('/pourcentages', [RapportController::class, 'updateCommission']);

            Route::get('/encheres/pending', [AdminEnchereController::class, 'pending']);
            Route::patch('/encheres/{enchere}/validate', [AdminEnchereController::class, 'validateEnchere']);
            Route::patch('/encheres/{enchere}/reject', [AdminEnchereController::class, 'reject']);
            Route::delete('/encheres/{enchere}', [AdminEnchereController::class, 'destroy']);

            Route::get('/analytics', [AnalyticsController::class, 'analytics']);
            Route::get('/tableau-bord', [AnalyticsController::class, 'tableauBord']);

            Route::get('/rapports', [RapportController::class, 'index']);
            Route::post('/rapports', [RapportController::class, 'store']);
            Route::get('/rapports/{rapport}', [RapportController::class, 'show']);

            Route::get('/litiges', [LitigeController::class, 'index']);
            Route::put('/litiges/{litige}', [LitigeController::class, 'update']);

            Route::post('/categories', [CategorieController::class, 'store']);
            Route::put('/categories/{categorie}', [CategorieController::class, 'update']);
            Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy']);
        });
    });
});
