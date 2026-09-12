<?php

use App\Http\Controllers\ControlPanelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
    Route::get('/dashboard/chart', [DashboardController::class, 'chart'])->name('dashboard.chart');

    // Register fixed node routes before the parameter route. This also prevents
    // a future non-numeric URL such as /nodes/create from being treated as a node.
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('nodes', NodeController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('/nodes/{node}', [NodeController::class, 'show'])->whereNumber('node')->name('nodes.show');
    Route::get('/nodes/{node}/chart', [NodeController::class, 'chart'])->whereNumber('node')->name('nodes.chart');
    Route::post('/nodes/{node}/restart', [NodeController::class, 'restart'])->whereNumber('node')->middleware('role:admin')->name('nodes.restart');

    Route::get('/status', [StatusController::class, 'index'])->name('status.index');
    Route::get('/status/compare', [StatusController::class, 'compare'])->name('status.compare');

    Route::get('/control', [ControlPanelController::class, 'index'])->name('control.index');
    Route::get('/control/status', [ControlPanelController::class, 'status'])->name('control.status');
    Route::post('/control', [ControlPanelController::class, 'update'])->name('control.update');

    Route::get('/export/sensor-logs', [ExportController::class, 'sensorLogs'])->name('export.sensor-logs');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
