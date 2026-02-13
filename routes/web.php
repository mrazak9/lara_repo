<?php

use App\Http\Controllers\BrowseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardDepositController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardPublishController;
use App\Http\Controllers\DashboardProfileController;
use App\Http\Controllers\DashboardRecordController;
use App\Http\Controllers\DashboardReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OaiController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::view('/about', 'static.about')->name('about');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/oai', [OaiController::class, 'index'])->middleware('throttle:oai')->name('oai');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemaps/items-{page}.xml', [SitemapController::class, 'items'])
    ->whereNumber('page')
    ->name('sitemap.items');

Route::prefix('browse')->group(function () {
    Route::get('/year/{year}', [BrowseController::class, 'byYear'])->whereNumber('year')->name('browse.year');
    Route::get('/unit/{slug}', [BrowseController::class, 'byUnit'])->name('browse.unit');
    Route::get('/subject/{slug}', [BrowseController::class, 'bySubject'])->name('browse.subject');
    Route::get('/author/{slug}', [BrowseController::class, 'byAuthor'])->name('browse.author');
});

Route::prefix('items')->group(function () {
    Route::get('/{slug}', [ItemController::class, 'show'])->name('items.show');
    Route::get('/{slug}/download/{file_id}', [ItemController::class, 'download'])->name('items.download');
    Route::get('/{slug}/export/ris', [ItemController::class, 'exportRis'])->name('items.export.ris');
    Route::get('/{slug}/export/bibtex', [ItemController::class, 'exportBibtex'])->name('items.export.bibtex');
});

Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/profile', [DashboardProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [DashboardProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:admin_perpus,super_admin')->group(function () {
        Route::get('/items', [DashboardRecordController::class, 'index'])->name('records.index');
        Route::get('/items/{item}/edit', [DashboardRecordController::class, 'edit'])->name('records.edit');
        Route::put('/items/{item}', [DashboardRecordController::class, 'update'])->name('records.update');
    });

    Route::middleware('role:depositor,super_admin,admin_perpus')->group(function () {
        Route::get('/deposits', [DashboardDepositController::class, 'index'])->name('deposits.index');
        Route::get('/deposits/create', [DashboardDepositController::class, 'create'])->name('deposits.create');
        Route::post('/deposits', [DashboardDepositController::class, 'store'])->name('deposits.store');
        Route::get('/deposits/{item}', [DashboardDepositController::class, 'show'])->name('deposits.show');
        Route::put('/deposits/{item}', [DashboardDepositController::class, 'update'])->name('deposits.update');
        Route::get('/deposits/{item}/wizard/people', [DashboardDepositController::class, 'wizardPeople'])->name('deposits.wizard.people');
        Route::post('/deposits/{item}/wizard/people', [DashboardDepositController::class, 'storeWizardPeople'])->name('deposits.wizard.people.store');
        Route::get('/deposits/{item}/wizard/subjects', [DashboardDepositController::class, 'wizardSubjects'])->name('deposits.wizard.subjects');
        Route::post('/deposits/{item}/wizard/subjects', [DashboardDepositController::class, 'storeWizardSubjects'])->name('deposits.wizard.subjects.store');
        Route::get('/deposits/{item}/wizard/files', [DashboardDepositController::class, 'wizardFiles'])->name('deposits.wizard.files');
        Route::post('/deposits/{item}/wizard/files', [DashboardDepositController::class, 'storeWizardFile'])->name('deposits.wizard.files.store');
        Route::patch('/deposits/{item}/wizard/files/{file}', [DashboardDepositController::class, 'updateWizardFile'])->name('deposits.wizard.files.update');
        Route::delete('/deposits/{item}/wizard/files/{file}', [DashboardDepositController::class, 'destroyWizardFile'])->name('deposits.wizard.files.destroy');
        Route::get('/deposits/{item}/wizard/review', [DashboardDepositController::class, 'wizardReview'])->name('deposits.wizard.review');
        Route::post('/deposits/{item}/submit', [DashboardDepositController::class, 'submit'])->name('deposits.submit');
    });

    Route::middleware('role:reviewer,admin_perpus,super_admin')->group(function () {
        Route::get('/review', [DashboardReviewController::class, 'index'])->name('review.index');
        Route::get('/review/{item}', [DashboardReviewController::class, 'show'])->name('review.show');
        Route::post('/review/{item}/decide', [DashboardReviewController::class, 'decide'])->name('review.decide');
    });

    Route::middleware('role:admin_perpus,super_admin')->group(function () {
        Route::get('/items/{item}/publish', [DashboardPublishController::class, 'show'])->name('publish.show');
        Route::post('/items/{item}/publish', [DashboardPublishController::class, 'publish'])->name('publish.store');
        Route::post('/items/{item}/withdraw', [DashboardPublishController::class, 'withdraw'])->name('publish.withdraw');
    });

    Route::middleware('role:admin_perpus,super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [DashboardAdminController::class, 'users'])->name('users.index');
        Route::patch('/users/{user}/role', [DashboardAdminController::class, 'updateUserRole'])->name('users.role.update');

        Route::get('/units', [DashboardAdminController::class, 'units'])->name('units.index');
        Route::post('/units', [DashboardAdminController::class, 'storeUnit'])->name('units.store');
        Route::put('/units/{unit}', [DashboardAdminController::class, 'updateUnit'])->name('units.update');
        Route::delete('/units/{unit}', [DashboardAdminController::class, 'destroyUnit'])->name('units.destroy');

        Route::get('/subjects', [DashboardAdminController::class, 'subjects'])->name('subjects.index');
        Route::post('/subjects', [DashboardAdminController::class, 'storeSubject'])->name('subjects.store');
        Route::put('/subjects/{subject}', [DashboardAdminController::class, 'updateSubject'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [DashboardAdminController::class, 'destroySubject'])->name('subjects.destroy');

        Route::get('/audit-logs', [DashboardAdminController::class, 'auditLogs'])->name('audit-logs.index');
    });
});
