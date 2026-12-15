<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplaintManageController;
use App\Http\Controllers\Admin\ComplaintReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExecutiveController;
use App\Http\Controllers\Admin\LoginLogController;
use App\Http\Controllers\Admin\SuggestionManageController;
use App\Http\Controllers\Admin\SuggestionRecipientController;
use App\Http\Controllers\Admin\SuggestionReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyMailController;
use App\Http\Controllers\StaffComplaintController;
use App\Http\Controllers\StaffSuggestionController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
    Route::get('/google/redirect', [GoogleAuthController::class, 'redirect'])->middleware('throttle:login')->name('google.redirect');
    Route::get('/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:login')->name('google.callback');

    Route::middleware(['portal.auth', 'portal.executive'])->group(function () {
        Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('portal.admin')->group(function () {
            Route::get('/complaints/create', [ComplaintManageController::class, 'create'])->name('complaints.create');
            Route::post('/complaints', [ComplaintManageController::class, 'store'])->name('complaints.store');
            Route::get('/complaints/{complaint}/edit', [ComplaintManageController::class, 'edit'])->name('complaints.edit');
            Route::put('/complaints/{complaint}', [ComplaintManageController::class, 'update'])->name('complaints.update');
            Route::delete('/complaints/{complaint}', [ComplaintManageController::class, 'destroy'])->name('complaints.destroy');
            Route::post('/complaints/{complaint}/result', [ComplaintReportController::class, 'recordResult'])->name('complaints.result');
        });

        Route::get('/complaints', [ComplaintReportController::class, 'index'])->name('complaints.index');
        Route::put('/complaints/{complaint}/executives', [ComplaintReportController::class, 'updateExecutives'])->name('complaints.executives');
        Route::get('/complaints/{complaint}', [ComplaintReportController::class, 'show'])->name('complaints.show');
        Route::get('/suggestions', [SuggestionReportController::class, 'index'])->name('suggestions.index');

        Route::middleware('portal.admin')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

            Route::post('/executives/stop-acting', [ExecutiveController::class, 'stopActing'])->name('executives.stop');
            Route::post('/executives/act/{username}', [ExecutiveController::class, 'act'])->name('executives.act')->where('username', '[A-Za-z0-9._-]+');
            Route::get('/executives', [ExecutiveController::class, 'index'])->name('executives.index');
            Route::get('/executives/create', [ExecutiveController::class, 'create'])->name('executives.create');
            Route::post('/executives', [ExecutiveController::class, 'store'])->name('executives.store');
            Route::get('/executives/{executive}/edit', [ExecutiveController::class, 'edit'])->name('executives.edit')->whereNumber('executive');
            Route::put('/executives/{executive}', [ExecutiveController::class, 'update'])->name('executives.update')->whereNumber('executive');
            Route::delete('/executives/{executive}', [ExecutiveController::class, 'destroy'])->name('executives.destroy')->whereNumber('executive');

            Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
            Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

            Route::get('/suggestions/create', [SuggestionManageController::class, 'create'])->name('suggestions.create');
            Route::post('/suggestions', [SuggestionManageController::class, 'store'])->name('suggestions.store');
            Route::get('/suggestions/{suggestion}/edit', [SuggestionManageController::class, 'edit'])->name('suggestions.edit');
            Route::put('/suggestions/{suggestion}', [SuggestionManageController::class, 'update'])->name('suggestions.update');
            Route::delete('/suggestions/{suggestion}', [SuggestionManageController::class, 'destroy'])->name('suggestions.destroy');
            Route::get('/suggestions/recipients', [SuggestionRecipientController::class, 'index'])->name('suggestions.recipients');
            Route::post('/suggestions/recipients', [SuggestionRecipientController::class, 'store'])->name('suggestions.recipients.store');
            Route::delete('/suggestions/recipients/{recipient}', [SuggestionRecipientController::class, 'destroy'])->name('suggestions.recipients.destroy');

            Route::get('/logins', [LoginLogController::class, 'index'])->name('logins.index');
        });
    });
});

Route::get('/complaint', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/complaint', [ComplaintController::class, 'store'])->middleware('throttle:forms')->name('complaints.store');
Route::get('/complaint/sent/{idsearch}', [ComplaintController::class, 'sent'])->name('complaints.sent');

Route::match(['get', 'post'], '/status', [StatusController::class, 'index'])->middleware('throttle:lookup')->name('status');

Route::get('/suggestion', [SuggestionController::class, 'create'])->name('suggestions.create');
Route::post('/suggestion', [SuggestionController::class, 'store'])->middleware('throttle:forms')->name('suggestions.store');
Route::get('/suggestion/sent', [SuggestionController::class, 'sent'])->name('suggestions.sent');

Route::get('/review/home', [StaffComplaintController::class, 'home'])->name('staff.home');
Route::get('/review/suggestions', [StaffSuggestionController::class, 'index'])->name('staff.suggestions');
Route::get('/review', [StaffComplaintController::class, 'show'])->name('staff.complaint');
Route::post('/review', [StaffComplaintController::class, 'update'])->name('staff.complaint.update');
Route::get('/review/saved', [StaffComplaintController::class, 'saved'])->name('staff.complaint.saved');
Route::get('/suggestion/review', [StaffSuggestionController::class, 'show'])->name('staff.suggestion');

Route::redirect('/index.php', '/');
Route::redirect('/sciweb', '/');
Route::redirect('/sciweb/', '/');
Route::redirect('/sciweb/index.php', '/');
Route::redirect('/sciweb/dean-direct_N.php', '/');

Route::get('/sciweb/dean-direct_sent_N.php', [ComplaintController::class, 'create']);
Route::post('/sciweb/dean-direct_sent_N.php', [ComplaintController::class, 'store'])->middleware('throttle:forms');

Route::match(['get', 'post'], '/sciweb/dean-direct_checkstatus_N.php', [StatusController::class, 'index'])->middleware('throttle:lookup');
Route::get('/sciweb/dean-direct_message_N.php', [SuggestionController::class, 'create']);
Route::post('/sciweb/dean-direct_message_N.php', [SuggestionController::class, 'store'])->middleware('throttle:forms');

Route::get('/notification1.php', [StaffComplaintController::class, 'show']);
Route::post('/notification1.php', [StaffComplaintController::class, 'update']);
Route::get('/notification.php', [StaffComplaintController::class, 'show']);
Route::post('/notification.php', [StaffComplaintController::class, 'update']);
Route::get('/notification3.php', [StaffSuggestionController::class, 'show']);

Route::get('/sent_mail.php', [LegacyMailController::class, 'complaint']);
Route::get('/sent_mail_message.php', [LegacyMailController::class, 'suggestion']);
