<?php

use Illuminate\Support\Facades\Route;
use LaraFlux\CmsCore\Http\Controllers\Admin\AdminController;
use LaraFlux\CmsCore\Http\Controllers\Admin\AddonController;
use LaraFlux\CmsCore\Http\Controllers\Admin\Auth\LoginController;
use LaraFlux\CmsCore\Http\Controllers\Admin\Auth\PasswordController;
use LaraFlux\CmsCore\Http\Controllers\Admin\MediaController;
use LaraFlux\CmsCore\Http\Controllers\Admin\ProfileController;
use LaraFlux\CmsCore\Http\Controllers\Admin\ThemeController;

$prefix = trim(config('cms.route_prefix', 'admin'), '/');
$adminMiddleware = config('cms.admin_middleware', ['web', 'admin']);
$webMiddleware = ['web'];

Route::prefix($prefix)
    ->as('admin.')
    ->group(function () use ($adminMiddleware, $webMiddleware) {
        Route::middleware($webMiddleware)->group(function () use ($adminMiddleware) {
            Route::middleware('admin.guest')->group(function () {
                Route::controller(LoginController::class)->group(function () {
                    Route::get('/', 'showLoginForm')->name('login');
                    Route::post('/', 'login')->name('login');
                });

                Route::controller(PasswordController::class)->group(function () {
                    Route::get('/forgot-password', 'showForgotForm')->name('password.forgot');
                    Route::post('/forgot-password', 'sendCode')->name('password.send');
                    Route::get('/verify-code', 'showVerifyForm')->name('password.verify.form');
                    Route::post('/verify-code', 'verifyCode')->name('password.verify');
                    Route::get('/reset-password', 'showResetForm')->name('password.reset.form');
                    Route::post('/reset-password', 'update')->name('password.update');
                });
            });

            Route::middleware($adminMiddleware)
                ->controller(LoginController::class)
                ->group(function () {
                    Route::get('/logout', 'logout')->name('logout');
                });
        });

        Route::middleware($adminMiddleware)->group(function () {
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

            Route::controller(AddonController::class)
                ->prefix('addons')
                ->name('addon.')
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('/status', 'status')->name('status');
                    Route::post('/add', 'add')->name('add');
                    Route::post('/delete', 'delete')->name('delete');
                });

            Route::get('/media', [MediaController::class, 'index'])->name('media.index');

            Route::controller(ProfileController::class)
                ->prefix('account')
                ->name('account.')
                ->group(function () {
                    Route::get('/profile', 'edit')->name('profile.edit');
                    Route::post('/profile', 'update')->name('profile.update');
                    Route::get('/password', 'password')->name('password.edit');
                    Route::post('/password', 'updatePassword')->name('password.update');
                });

            Route::controller(ThemeController::class)
                ->prefix('theme')
                ->name('theme.')
                ->group(function () {
                    Route::get('/list', 'list')->name('list');
                    Route::get('/activate/{themeId}', 'activate')->name('activate');
                    Route::get('/customize/{page}', 'customize')->name('customize');
                    Route::post('/store-customization/{page}/{section}/{repeaterKey?}', 'storeCustomization')->name('customization.store');
                    Route::get('/delete-element/{page}/{section}/{repeaterKey}/{id}', 'deleteElement')->name('element.delete');

                    Route::post('/ai/generate', 'aiGenerate')->name('ai.generate');
                    Route::get('/ai-settings', 'aiSettings')->name('ai.settings');
                    Route::post('/ai-settings', 'aiSettingsUpdate')->name('ai.settings.update');

                    Route::post('/seo-update', 'seoUpdate')->name('seo.update');
                    Route::post('/logo-icon-update', 'logoIconUpdate')->name('logoIcon.update');

                    Route::post('/push-section', 'pushSection')->name('push.section');
                    Route::post('/delete-pushed-section', 'deletePushedSection')->name('delete.pushed.section');
                });
        });
    });
