<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\SocialLinkController as AdminSocialLinkController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
Route::get('/skills', [SkillController::class, 'index'])->name('skills');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Public CV Download and View
Route::get('/cv/download', [CvController::class, 'download'])->name('cv.download');
Route::get('/cv/view', [CvController::class, 'view'])->name('cv.view');

/*
|--------------------------------------------------------------------------
| Admin Guest Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

/*
|--------------------------------------------------------------------------
| Protected Admin Panel Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index']);
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // About Management (Single Profile)
    Route::get('/about', [AdminAboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AdminAboutController::class, 'update'])->name('about.update');

    // Projects CRUD
    Route::resource('projects', AdminProjectController::class)->except(['show']);

    // Experience CRUD
    Route::resource('experiences', AdminExperienceController::class)->except(['show']);

    // Skills CRUD
    Route::resource('skills', AdminSkillController::class)->except(['show']);

    // Social Links
    Route::resource('social-links', AdminSocialLinkController::class)->only(['store', 'update', 'destroy']);

    // CV & Contact Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/contact', [AdminSettingController::class, 'updateContact'])->name('settings.contact.update');
    Route::post('/settings/cv', [AdminSettingController::class, 'uploadCv'])->name('settings.cv.upload');
    Route::post('/settings/cv/{cv}/toggle', [AdminSettingController::class, 'toggleCvActive'])->name('settings.cv.toggle');
    Route::delete('/settings/cv/{cv}', [AdminSettingController::class, 'deleteCv'])->name('settings.cv.delete');
});
