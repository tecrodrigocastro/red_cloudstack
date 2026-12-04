<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Control\Http\Controllers\JobsController;
use Modules\Control\Http\Controllers\ServiceOfferingsController;
use Modules\Control\Http\Controllers\TemplatesController;
use Modules\Control\Http\Controllers\VirtualMachinesController;
use Modules\Control\Http\Controllers\ZonesController;

Route::middleware(['api', 'auth:sanctum'])->prefix('api/v1')->group(function (): void {
    Route::get('zones', [ZonesController::class, 'index']);
    Route::get('service-offerings', [ServiceOfferingsController::class, 'index']);
    Route::get('templates', [TemplatesController::class, 'index']);
    Route::get('jobs/{jobId}', [JobsController::class, 'show']);

    Route::get('virtual-machines', [VirtualMachinesController::class, 'index']);

    Route::middleware('throttle:cloudstack-write')->group(function (): void {
        Route::post('virtual-machines', [VirtualMachinesController::class, 'store']);
        Route::post('virtual-machines/{virtualMachine}/start', [VirtualMachinesController::class, 'start']);
        Route::post('virtual-machines/{virtualMachine}/stop', [VirtualMachinesController::class, 'stop']);
        Route::post('virtual-machines/{virtualMachine}/reboot', [VirtualMachinesController::class, 'reboot']);
        Route::delete('virtual-machines/{virtualMachine}', [VirtualMachinesController::class, 'destroy']);
    });
});
