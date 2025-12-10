<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\WorklistController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // 1. DASHBOARD (statistik)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
    Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware('auth');
});

// 2. INPUT PENGARSIPAN — LANGSUNG KE DAFTAR KATEGORI (PAKAI SEEDER)
Route::get('/pengarsipan', function () {
    return view('pengarsipan');
})->name('pengarsipan')->middleware('auth');

    // Hanya admin
    Route::middleware('role:admin,keuangan')->group(function () {
        // Hirarki
        Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/sub-categories/{subCategory:slug}', [CategoryController::class, 'subCategory'])->name('subcategories.show');
        Route::get('/rak/{rak}', [CategoryController::class, 'rak'])->name('rak.show');
        Route::get('/folder/{folder}', [CategoryController::class, 'folder'])->name('folder.show');
        Route::get('/admin/users', function () {return view('admin.users'); })->name('admin.users');
    });

    // Resource untuk kategori (semua user bisa lihat, admin bisa kelola)
    Route::resource('categories', CategoryController::class)->parameters([
        'categories' => 'category:slug'
    ]);

    // 4 Kartu besar
    Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
        ->name('categories.show');

    // UP Bendahara → KKP/RM/TUP
    Route::get('/sub-categories/{subCategory:slug}', [CategoryController::class, 'subCategory'])
        ->name('subcategories.show');

    // Rak (untuk semua kategori & sub kategori)
    Route::get('/rak/{rak}', [CategoryController::class, 'rak'])->name('rak.show');

    // Folder
    Route::get('/folder/{folder}', [CategoryController::class, 'folder'])->name('folder.show');

    // CRUD (admin only)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengarsipan', fn() => view('pengarsipan'))->name('pengarsipan');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/rak', [RakController::class, 'store'])->name('rak.store');
    Route::post('/folder', [FolderController::class, 'store'])->name('folder.store');
    
    Route::get('/rak/{rak}', [CategoryController::class, 'rak'])->name('rak.show');
    Route::get('/folder/{folder}', [CategoryController::class, 'folder'])->name('folder.show');

    Route::put('/rak/{rak}', [RakController::class, 'update'])->name('rak.update');
    Route::delete('/rak/{rak}', [RakController::class, 'destroy'])->name('rak.destroy');

    Route::put('/folder/{folder}', [FolderController::class, 'update'])->name('folder.update');
    Route::delete('/folder/{folder}', [FolderController::class, 'destroy'])->name('folder.destroy');

    // Route Document
    Route::post('/document', [DocumentController::class, 'store'])->name('document.store');
    Route::get('/folder/{folder}/upload', [DocumentController::class, 'create'])->name('document.create');
    Route::delete('/document/{document}', [DocumentController::class, 'destroy'])->name('document.destroy');
    Route::get('/document/{document}/download', [DocumentController::class, 'download'])->name('document.download');
    Route::get('/document/{document}/edit', [DocumentController::class, 'edit'])->name('document.edit');
    Route::put('/document/{document}', [DocumentController::class, 'update'])->name('document.update');

    Route::get('/categories/up-bendahara', [CategoryController::class, 'upBendahara'])->name('categories.up-bendahara');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::post('/subcategories', [SubCategoryController::class, 'store'])->name('subcategories.store');
    Route::put('/subcategories/{subcategory}', [SubCategoryController::class, 'update'])->name('subcategories.update');
    
    Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware('auth');

    Route::resource('pengajuan', PengajuanController::class);
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show')->middleware('auth');
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [PengajuanController::class, 'update'])->name('pengajuan.update');
    Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');

    // Work List (untuk Keuangan / staff)
    Route::get('/worklist', [WorkListController::class, 'index'])->name('worklist.index');
    Route::get('/worklist/{pengajuan}/verifikasi', [WorkListController::class, 'verifikasi'])->name('worklist.verifikasi');
    Route::post('/worklist/{pengajuan}/verifikasi', [WorkListController::class, 'storeVerifikasi'])->name('worklist.storeVerifikasi');
    
});

require __DIR__ . '/auth.php';
