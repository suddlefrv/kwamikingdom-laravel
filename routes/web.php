<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EpisodeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CreditsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\SpecialsController;
use App\Http\Middleware\TrackLatestWatched;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\WatchController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ShortController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\CommunityController;


Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['tr', 'en', 'ar','fr', 'de', 'es', 'it', 'pt', 'ru'])) {
        Session::put('locale', $locale);
    }

    return redirect()->back();
});


Route::post('/api/continue-watch', [WatchController::class, 'storeTime']);
Route::get('/api/watch/{seasonid}/{episodeid}/source', [WatchController::class, 'source'])
    ->name('watch.source');
Route::middleware([TrackLatestWatched::class])->group(function () {
    Route::get('/watch/special/{seasonid}/{episodeid}', [WatchController::class, 'special'])->name('watch.special');
    Route::get('/watch/{seasonid}/{episodeid}/{episodegr}', [WatchController::class, 'normal'])->name('watch.normal');
});
Route::get('/watch/{seasonid}/{episodeid}/{episodegr}/download', [WatchController::class, 'download'])
    ->middleware('auth')
    ->name('watch.download');



Route::get('/season/{id}', [SeasonController::class, 'show'])->name('season.show');
Route::get('/credits', [CreditsController::class, 'index'])->name('credits.show');
Route::get('/translation', [TranslationController::class, 'index'])->name('translation.index');
Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
Route::get('/leaderboard', [CommunityController::class, 'leaderboard'])->name('community.leaderboard');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/clips', [ShortController::class, 'index'])->name('shorts.index');
Route::get('/clips/{short}', [ShortController::class, 'show'])->name('shorts.show');

Route::get('/live', function () {
   return view('live');
})->name('live');

Route::post('/comment', [CommentController::class, 'store'])->name('comment.post')->middleware(['auth', 'throttle:5,1']);
Route::post('/comment/{comment}/like', [CommentController::class, 'like'])->name('comment.like')->middleware(['auth', 'throttle:30,1']);


Route::get('/privacy-policy', function () {
    return view('privacy');
})->name('privacy');
Route::get('/terms-conditions', function () {
    return view('terms');
})->name('terms');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/auth/discord/redirect', [\App\Http\Controllers\AccountController::class, 'discordRedirect'])->name('discord.redirect');
Route::get('/auth/discord/register', [\App\Http\Controllers\AccountController::class, 'discordRegisterRedirect'])->name('discord.register');
Route::get('/auth/discord/callback', [\App\Http\Controllers\AccountController::class, 'discordCallback'])->name('discord.callback');


Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/schedule', [\App\Http\Controllers\Admin\ScheduleController::class, 'index'])->name('schedule.index');
    Route::get('/schedule/add', [\App\Http\Controllers\Admin\ScheduleController::class, 'create'])->name('schedule.create');
    Route::post('/schedule', [\App\Http\Controllers\Admin\ScheduleController::class, 'store'])->name('schedule.store');
    Route::get('/schedule/{schedule}/edit', [\App\Http\Controllers\Admin\ScheduleController::class, 'edit'])->name('schedule.edit');
    Route::put('/schedule/{schedule}', [\App\Http\Controllers\Admin\ScheduleController::class, 'update'])->name('schedule.update');
    Route::delete('/schedule/{schedule}', [\App\Http\Controllers\Admin\ScheduleController::class, 'destroy'])->name('schedule.destroy');

    // Seasons
    Route::get('/seasons', [\App\Http\Controllers\Admin\SeasonController::class, 'index'])->name('seasons.index');
    Route::get('/seasons/add', [\App\Http\Controllers\Admin\SeasonController::class, 'create'])->name('seasons.create');
    Route::get('/seasons/edit/{id}', [\App\Http\Controllers\Admin\SeasonController::class, 'edit'])->name('seasons.edit');
    Route::post('/seasons/store', [\App\Http\Controllers\Admin\SeasonController::class, 'store'])->name('seasons.store');
    Route::put('/seasons/{id}', [\App\Http\Controllers\Admin\SeasonController::class, 'update'])->name('seasons.update');


    //Episodes

    Route::get('/episodes', [\App\Http\Controllers\Admin\EpisodeController::class, 'index'])->name('episodes.index');
    Route::get('/episodes/add', [\App\Http\Controllers\Admin\EpisodeController::class, 'create'])->name('episodes.create');
    Route::get('/episodes/edit/{id}', [\App\Http\Controllers\Admin\EpisodeController::class, 'edit'])->name('episodes.edit');
    Route::delete("/episodes/destroy/{id}", [\App\Http\Controllers\Admin\EpisodeController::class, 'destroy'])->name('episodes.destroy');
    Route::put('/episodes/{id}', [EpisodeController::class, 'update'])->name('episodes.update');
    Route::post('/episodes/store', [\App\Http\Controllers\Admin\EpisodeController::class, 'store'])->name('episodes.store');

    // Shorts
    Route::get('/shorts', [\App\Http\Controllers\Admin\ShortController::class, 'index'])->name('shorts.index');
    Route::get('/shorts/add', [\App\Http\Controllers\Admin\ShortController::class, 'create'])->name('shorts.create');
    Route::post('/shorts', [\App\Http\Controllers\Admin\ShortController::class, 'store'])->name('shorts.store');
    Route::get('/shorts/{short}/edit', [\App\Http\Controllers\Admin\ShortController::class, 'edit'])->name('shorts.edit');
    Route::put('/shorts/{short}', [\App\Http\Controllers\Admin\ShortController::class, 'update'])->name('shorts.update');
    Route::delete('/shorts/{short}', [\App\Http\Controllers\Admin\ShortController::class, 'destroy'])->name('shorts.destroy');
});

Route::middleware(['auth', 'is_super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/edit/{id}', [UserController::class, 'update'])->name('users.update');
    Route::get('/users/add', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/maintenance', [\App\Http\Controllers\Admin\MaintenanceController::class, 'edit'])->name('maintenance.edit');
    Route::put('/maintenance', [\App\Http\Controllers\Admin\MaintenanceController::class, 'update'])->name('maintenance.update');
});

Route::middleware(['auth', 'is_comment_moderator'])->prefix('admin')->name('admin.')->group(function () {
    //Comments
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/comments', [\App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
    Route::get('/comments/trash', [\App\Http\Controllers\Admin\CommentController::class, 'trash'])->name('comments.trash');
    Route::post('/comments/{id}/restore', [\App\Http\Controllers\Admin\CommentController::class, 'restore'])->name('comments.restore');
    Route::get('/comments/edit/{id}', [\App\Http\Controllers\Admin\CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{id}', [\App\Http\Controllers\Admin\CommentController::class, 'update'])->name('comments.update');

});

Route::post('/admin/ajax/refresh-users', [\App\Http\Controllers\Admin\UserAjaxController::class, 'refresh'])
    ->middleware(['auth', 'is_super_admin', 'throttle:60,1'])
    ->name('admin.ajax.refresh-users');

Route::post('/admin/ajax/refresh-episodes', [\App\Http\Controllers\Admin\EpisodeAjaxController::class, 'refresh'])
    ->middleware(['auth', 'is_admin', 'throttle:60,1'])
    ->name('admin.ajax.refresh-episodes');

Route::post('/admin/ajax/deleteComment', [\App\Http\Controllers\Admin\CommentController::class, 'delete'])
    ->middleware(['auth', 'is_comment_moderator', 'throttle:30,1'])
    ->name('admin.ajax.deleteComment');

Route::middleware('auth')->group(function () {
    Route::get('/achievements', [CommunityController::class, 'achievements'])->name('community.achievements');
    Route::post('/account/check-in', [CommunityController::class, 'checkIn'])->name('community.checkin');
    Route::get('/account', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/account', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/account/rewards', [ProfileController::class, 'updateRewards'])->name('profile.rewards.update');
    Route::delete('/account', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/account/logout', [ProfileController::class, 'logout'])->name('profile.logout');

    Route::post('/account/update', [\App\Http\Controllers\AccountController::class, 'update'])->name('account.update');
    Route::delete('/account/discord', [\App\Http\Controllers\AccountController::class, 'discordUnlink'])->name('discord.unlink');
    Route::post('/account/security', [\App\Http\Controllers\AccountController::class, 'security'])->name('account.security');
    Route::post('/account/security/question', [\App\Http\Controllers\AccountController::class, 'securityQuestion'])->name('account.security.question');
    Route::post('/account/security/2fa/enable', [\App\Http\Controllers\AccountController::class, 'enableTwoFactor'])->name('account.security.2fa.enable');
    Route::post('/account/security/2fa/disable', [\App\Http\Controllers\AccountController::class, 'disableTwoFactor'])->name('account.security.2fa.disable');
    Route::delete('/account/security/devices/{device}', [\App\Http\Controllers\AccountController::class, 'revokeDevice'])->name('account.security.device.revoke');

});

Route::get('/specials', [SpecialsController::class, 'show'])->name('specials');
Route::post('/comment/reply', [ReplyController::class, 'store'])->name('comment.reply')->middleware(['auth', 'throttle:10,1']);
Route::post('/replies/fetch', [ReplyController::class, 'fetch'])->name('replies.fetch')->middleware('throttle:60,1');



require __DIR__.'/auth.php';
