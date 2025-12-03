<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboard;


Route::get('/', [App\Http\Controllers\ContentController::class, 'home'])->name('home');

// User Route
Route::get('/lapor-judi', [ReportController::class, 'create'])->name('report.create');
Route::post('/lapor-judi', [ReportController::class, 'store'])->name('report.store');


Route::middleware('admin')->group(function () {
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.create');
    Route::get('/admin/reports/{id}/edit', [App\Http\Controllers\ReportController::class, 'edit'])->name('admin.reports.edit');
    Route::put('/admin/reports/{id}', [App\Http\Controllers\ReportController::class, 'update'])->name('admin.reports.update');
    Route::delete('/admin/reports/{id}', [App\Http\Controllers\ReportController::class, 'destroy'])->name('admin.reports.destroy');
});


// Admin Protected Routes
Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admincontroller::class, 'index'])->name('admin.dashboard');
});

// AI Chat Route
Route::get('/ai_chat', [App\Http\Controllers\AIcontroller::class, 'index'])->name('ai_chat');

Route::get('/content', [App\Http\Controllers\ContentController::class, 'content'])->name('content');

Route::get('/article', [App\Http\Controllers\ContentController::class, 'article'])->name('article');
Route::get('/article2', [App\Http\Controllers\ContentController::class, 'article2'])->name('article2');
Route::get('/article3', [App\Http\Controllers\ContentController::class, 'article3'])->name('article3');
Route::get('/article4', [App\Http\Controllers\ContentController::class, 'article4'])->name('article4');
Route::get('/article5', [App\Http\Controllers\ContentController::class, 'article5'])->name('article5');
Route::get('/article6', [App\Http\Controllers\ContentController::class, 'article6'])->name('article6');
Route::get('/article7', [App\Http\Controllers\ContentController::class, 'article7'])->name('article7');
Route::get('/article8', [App\Http\Controllers\ContentController::class, 'article8'])->name('article8');


Route::get('/about', [App\Http\Controllers\ContentController::class, 'about'])->name('about');