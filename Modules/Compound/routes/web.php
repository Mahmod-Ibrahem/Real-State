<?php

use Illuminate\Support\Facades\Route;
use Modules\Compound\Enums\CompoundPermission;
use Modules\Compound\Http\Controllers\Admin\CompoundController;
use Modules\Compound\Http\Controllers\Admin\DeveloperController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('developers', [DeveloperController::class, 'index'])->name('developers.index')
        ->middleware(['auth', CompoundPermission::ViewDevelopers->middleware()]);
    Route::post('developers', [DeveloperController::class, 'store'])->name('developers.store')
        ->middleware(['auth', CompoundPermission::CreateDevelopers->middleware()]);
    Route::match(['put', 'patch'], 'developers/{developer}', [DeveloperController::class, 'update'])->name('developers.update')
        ->middleware(['auth', CompoundPermission::EditDevelopers->middleware()]);
    Route::delete('developers/{developer}', [DeveloperController::class, 'destroy'])->name('developers.destroy')
        ->middleware(['auth', CompoundPermission::DeleteDevelopers->middleware()]);

    Route::get('compounds', [CompoundController::class, 'index'])->name('compounds.index')
        ->middleware(['auth', CompoundPermission::View->middleware()]);
    Route::get('compounds/create', [CompoundController::class, 'create'])->name('compounds.create')
        ->middleware(['auth', CompoundPermission::Create->middleware()]);
    Route::post('compounds', [CompoundController::class, 'store'])->name('compounds.store')
        ->middleware(['auth', CompoundPermission::Create->middleware()]);
    Route::get('compounds/{compound}/edit', [CompoundController::class, 'edit'])->name('compounds.edit')
        ->middleware(['auth', CompoundPermission::Edit->middleware()]);
    Route::match(['put', 'patch'], 'compounds/{compound}', [CompoundController::class, 'update'])->name('compounds.update')
        ->middleware(['auth', CompoundPermission::Edit->middleware()]);
    Route::delete('compounds/{compound}', [CompoundController::class, 'destroy'])->name('compounds.destroy')
        ->middleware(['auth', CompoundPermission::Delete->middleware()]);
});
