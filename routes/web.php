<?php

use App\Http\Controllers\ControlPanelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HistoricalController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');

    Route::get('/nodes/{node}', [NodeController::class, 'show'])->name('nodes.show');
    Route::get('/nodes/{node}/chart', [NodeController::class, 'chart'])->name('nodes.chart');
    Route::post('/nodes/{node}/restart', [NodeController::class, 'restart'])->middleware('role:admin')->name('nodes.restart');

    Route::get('/historical', [HistoricalController::class, 'index'])->name('historical.index');
    Route::get('/historical/compare', [HistoricalController::class, 'compare'])->name('historical.compare');

    Route::get('/control', [ControlPanelController::class, 'index'])->name('control.index');
    Route::get('/control/status', [ControlPanelController::class, 'status'])->name('control.status');
    Route::post('/control', [ControlPanelController::class, 'update'])->name('control.update');

    Route::get('/export/sensor-logs', [ExportController::class, 'sensorLogs'])->name('export.sensor-logs');

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('nodes', NodeController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
