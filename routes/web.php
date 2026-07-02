<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Mahasiswa\DashboardController as DashboardMahasiswa;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Mahasiswa\ProfileController;
use App\Http\Controllers\Mahasiswa\UserSkillController;
use App\Http\Controllers\Mahasiswa\MatchController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // List User
    Route::get('admin/users', [UserController::class, 'index'])->name('admin.users.index');
    // Form Tambah
    Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    // Simpan User
    Route::post('admin/users/store', [UserController::class, 'store'])->name('admin.users.store');
    // Detail User
    Route::get('admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    // Form Edit
    Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    // Update
    Route::put('admin/users/{user}/update', [UserController::class, 'update'])->name('admin.users.update');
    // Delete
    Route::delete('admin/users/{user}/delete', [UserController::class, 'destroy'])->name('admin.users.delete');

    Route::get('admin/skill-categories', [SkillCategoryController::class, 'index'])->name('admin.skill-category.index');
    Route::post('admin/skill-categories/store', [SkillCategoryController::class, 'store'])->name('admin.skill-category.store');
    Route::post('admin/skill-categories/{skillCategory}/update', [SkillCategoryController::class, 'update'])->name('admin.skill-category.update');
    Route::delete('admin/skill-categories/{skillCategory}/delete', [SkillCategoryController::class, 'destroy'])->name('admin.skill-category.delete');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/create', [ProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile/store', [ProfileController::class, 'store'])->name('profile.store');

    Route::get('/skill/create', [UserSkillController::class, 'create'])->name('skill.create');
    Route::post('/skill/store', [UserSkillController::class, 'store'])->name('skill.store');
});

Route::middleware(['auth', 'mahasiswa', 'check.profile', 'check.skill'])->group(function () {
    // Redirect dashboard ke discover
    Route::get('/mahasiswa/dashboard', function () {
        return redirect()->route('discover');
    })->name('mahasiswa.dashboard');

    // Discover & Match
    Route::get('/discover', [MatchController::class, 'discover'])->name('discover');
    Route::get('/discover/next', [MatchController::class, 'nextRecommendation'])->name('discover.next');
    Route::get('/discover/{id}', [MatchController::class, 'detail'])->name('discover.detail');
    Route::post('/swipe/{id}/like', [MatchController::class, 'like'])->name('swipe.like');
    Route::post('/swipe/{id}/pass', [MatchController::class, 'pass'])->name('swipe.pass');
    Route::get('/matches', [MatchController::class, 'matches'])->name('matches');
    Route::get('/requests', [MatchController::class, 'requests'])->name('requests');
});

