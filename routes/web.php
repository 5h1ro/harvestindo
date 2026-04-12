<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/blog', function () {
    return view('pages.landing.blog.index', ['title' => 'Blog']);
})->name('blog');

Route::get('/blog/detail', function () {
    return view('pages.landing.blog.detail', ['title' => 'Blog Detail']);
})->name('blog-detail');

// dashboard pages
Route::get('/', function () {
    return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
})->name('dashboard');

// calender pages
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');

// profile pages
Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');


// authentication pages
use App\Http\Controllers\AuthController;

Route::get('/signin', [AuthController::class , 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/signin', [AuthController::class , 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');

use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ProfileController;

Route::prefix('admin')->middleware(['auth', 'setActiveTenant'])->group(function () {
    Route::get('/', function () {
            return view('admin.dashboard');
        }
        )->name('dashboard');

        Route::resource('tenants', TenantController::class);

        Route::resource('posts', PostController::class);
        Route::get('posts/pinned', [PostController::class , 'pinned'])->name('posts.pinned');
        Route::get('posts/popular', [PostController::class , 'popular'])->name('posts.popular');
        Route::post('posts/tinymce-upload', [PostController::class , 'tinyUpload'])->name('posts.tinymce.upload');

        Route::resource('pages', PageController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('tags', TagController::class);

        Route::get('media', [MediaController::class , 'index'])->name('media.index');
        Route::post('media/upload', [MediaController::class , 'upload'])->name('media.upload');
        Route::delete('media/{id}', [MediaController::class , 'destroy'])->name('media.destroy');

        Route::post('switch-tenant', [TenantController::class , 'switchTenant'])->name('switch.tenant');

        Route::get('profile', [ProfileController::class , 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class , 'update'])->name('profile.update');
        Route::get('profile/password', [ProfileController::class , 'editPassword'])->name('profile.password');
        Route::put('profile/password', [ProfileController::class , 'updatePassword'])->name('profile.password.update');
    });