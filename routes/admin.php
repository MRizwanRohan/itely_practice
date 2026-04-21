<?php

use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\FormController as AdminFormController;
use App\Http\Controllers\Admin\FormSubmissionController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\PageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('home');
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('forms', AdminFormController::class)->except(['show']);
        Route::get('submissions', [FormSubmissionController::class, 'index'])->name('submissions.index');
        Route::patch('submissions/{submission}/mark-read', [FormSubmissionController::class, 'markRead'])->name('submissions.mark-read');
        Route::patch('submissions/mark-all-read', [FormSubmissionController::class, 'markAllRead'])->name('submissions.mark-all-read');
        Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');
        Route::resource('services', ServiceController::class)->except(['show']);

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        // Settings Routes
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        // Hero Slider Routes
        Route::resource('hero-sliders', HeroSliderController::class)->except(['show', 'create', 'edit']);

        // Page Routes
        Route::post('pages/upload-image', [PageController::class, 'uploadImage'])->name('pages.upload-image');
        Route::resource('pages', PageController::class)->except(['show']);
    });
