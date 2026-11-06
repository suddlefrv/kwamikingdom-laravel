<?php

use App\Http\Controllers\Api\MobileApiController;
use App\Http\Middleware\ApiTokenAuth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommunityController;

Route::middleware('throttle:api')->group(function () {
    Route::get('/seasons', [MobileApiController::class, 'seasons']);
    Route::get('/seasons/{season}', [MobileApiController::class, 'season']);
    Route::get('/episodes', [MobileApiController::class, 'episodes']);
    Route::get('/episodes/{episode}', [MobileApiController::class, 'episode']);
    Route::get('/home', [MobileApiController::class, 'home']);
    Route::get('/schedule', [MobileApiController::class, 'schedule']);
    Route::get('/specials', [MobileApiController::class, 'specials']);
    Route::get('/episodes/{episode}/comments', [MobileApiController::class, 'comments']);
    Route::get('/comments/{comment}/replies', [MobileApiController::class, 'replies']);
    Route::get('/translations', [MobileApiController::class, 'translations']);
    Route::get('/legal/{page}', [MobileApiController::class, 'legal']);
    Route::get('/credits', [MobileApiController::class, 'credits']);
    Route::get('/leaderboard', [CommunityController::class, 'leaderboardApi']);
    Route::post('/auth/login', [MobileApiController::class, 'login']);
    Route::post('/auth/register', [MobileApiController::class, 'register']);
});

Route::middleware([ApiTokenAuth::class, 'throttle:api'])->group(function () {
    Route::get('/me', [MobileApiController::class, 'me']);
    Route::get('/me/achievements', [CommunityController::class, 'achievementsApi']);
    Route::patch('/me/profile', [MobileApiController::class, 'updateProfile']);
    Route::get('/me/security', [MobileApiController::class, 'security']);
    Route::post('/me/security/password', [MobileApiController::class, 'changePassword']);
    Route::post('/me/security/question', [MobileApiController::class, 'updateSecurityQuestion']);
    Route::post('/me/security/2fa/setup', [MobileApiController::class, 'twoFactorSetup']);
    Route::post('/me/security/2fa/enable', [MobileApiController::class, 'enableTwoFactor']);
    Route::post('/me/security/2fa/disable', [MobileApiController::class, 'disableTwoFactor']);
    Route::delete('/me', [MobileApiController::class, 'deleteAccount']);
    Route::post('/auth/logout', [MobileApiController::class, 'logout']);
    Route::post('/auth/revoke-other-sessions', [MobileApiController::class, 'revokeOtherTokens']);
    Route::get('/me/progress', [MobileApiController::class, 'progress']);
    Route::put('/me/progress', [MobileApiController::class, 'updateProgress']);
    Route::post('/episodes/{episode}/comments', [MobileApiController::class, 'storeComment']);
    Route::post('/comments/{comment}/like', [MobileApiController::class, 'toggleCommentLike']);
    Route::post('/comments/{comment}/replies', [MobileApiController::class, 'storeReply']);
    Route::get('/episodes/{episode}/stream', [MobileApiController::class, 'stream']);
});
