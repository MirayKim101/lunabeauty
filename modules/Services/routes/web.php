<?php

use Illuminate\Support\Facades\Route;
use Modules\Services\App\Controllers\Admin\CategoryServiceController;
use Modules\Services\App\Controllers\Admin\ServiceController;

Route::group(['prefix' => 'admin/services', 'middleware' => ['web', 'dashboard', 'module:services']], function () {
    Route::get('/index', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/show/{service}', [ServiceController::class, 'show'])->name('admin.services.show');
    Route::get('/create/{category?}', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/store', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/edit/{service}', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::patch('/update/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/delete/{service}/{category?}', [ServiceController::class, 'destroy'])->name('admin.services.delete');
    Route::post('/uploadPreview/{service?}', [ServiceController::class, 'uploadPreview'])->name('admin.services.uploadPreview');
    Route::post('/{service}/update-sort', [ServiceController::class, 'updateSort'])->name('admin.services.updateSort');
    Route::post('/getServicesSort', [ServiceController::class, 'getServicesSort'])->name('admin.services.getServicesSort');

    Route::group(['prefix' => 'category'], function () {
        Route::get(uri: '/create', action: [CategoryServiceController::class, 'create'])->name(name: 'admin.services.category.create');
        Route::post(uri: '/store', action: [CategoryServiceController::class, 'store'])->name(name: 'admin.services.category.store');
        Route::get(uri: '/edit/{categoryService}', action: [CategoryServiceController::class, 'edit'])->name(name: 'admin.services.category.edit');
        Route::patch(uri: '/update/{categoryServiceModel}', action: [CategoryServiceController::class, 'update'])->name(name: 'admin.services.category.update');
        Route::delete(uri: '/delete/{categoryService}', action: [CategoryServiceController::class, 'destroy'])->name(name: 'admin.services.category.delete');
        Route::get(uri: '/show/{categoryService}', action: [CategoryServiceController::class, 'show'])->name(name: 'admin.services.category.show');
        Route::post('/{categoryService}/update-sort', [CategoryServiceController::class, 'updateSort'])->name('admin.services.category.updateSort');
        Route::post('/getServicesCategorySort', [CategoryServiceController::class, 'getServicesCategorySort'])->name('admin.services.category.getServicesCategorySort');
    });
});

Route::group(['prefix' => 'service', 'middleware' => ['web', 'module:services']], function () {
    Route::get('/index', [\Modules\Services\App\Controllers\Public\ServiceController::class, 'index'])->name('services.index');
    Route::get('/{service}', [\Modules\Services\App\Controllers\Public\ServiceController::class, 'show'])->name('services.show');
    Route::get(uri: '/category/{category}', action: [\Modules\Services\App\Controllers\Public\CategoryServiceController::class, 'category'])->name(name: 'services.category');
    Route::get(uri: '/category/{category}/service/{service}', action: [\Modules\Services\App\Controllers\Public\ServiceController::class, 'show'])->name(name: 'services.category.service');
});

