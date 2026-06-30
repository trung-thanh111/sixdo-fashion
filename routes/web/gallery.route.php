<?php   
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\V1\Gallery\GalleryCatalogueController;
use App\Http\Controllers\Backend\V1\Gallery\GalleryController;

Route::group(['middleware' => ['admin','locale','backend_default_locale']], function () {

    Route::group(['prefix' => 'gallery/catalogue'], function () {
        Route::get('index', [GalleryCatalogueController::class, 'index'])->name('gallery.catalogue.index');
        Route::get('create', [GalleryCatalogueController::class, 'create'])->name('gallery.catalogue.create');
        Route::post('store', [GalleryCatalogueController::class, 'store'])->name('gallery.catalogue.store');
        Route::get('{id}/edit', [GalleryCatalogueController::class, 'edit'])->where(['id' => '[0-9]+'])->name('gallery.catalogue.edit');
        Route::post('{id}/update', [GalleryCatalogueController::class, 'update'])->where(['id' => '[0-9]+'])->name('gallery.catalogue.update');
        Route::get('{id}/delete', [GalleryCatalogueController::class, 'delete'])->where(['id' => '[0-9]+'])->name('gallery.catalogue.delete');
        Route::delete('{id}/destroy', [GalleryCatalogueController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('gallery.catalogue.destroy');
    });

    Route::group(['prefix' => 'gallery'], function () {
        Route::get('index', [GalleryController::class, 'index'])->name('gallery.index');
        Route::get('create', [GalleryController::class, 'create'])->name('gallery.create');
        Route::post('store', [GalleryController::class, 'store'])->name('gallery.store');
        Route::get('{id}/edit', [GalleryController::class, 'edit'])->where(['id' => '[0-9]+'])->name('gallery.edit');
        Route::post('{id}/update', [GalleryController::class, 'update'])->where(['id' => '[0-9]+'])->name('gallery.update');
        Route::get('{id}/delete', [GalleryController::class, 'delete'])->where(['id' => '[0-9]+'])->name('gallery.delete');
        Route::delete('{id}/destroy', [GalleryController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('gallery.destroy');
    });

});
