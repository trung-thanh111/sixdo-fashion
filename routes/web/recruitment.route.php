<?php   
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\V1\Recruitment\RecruitmentController;

Route::group(['middleware' => ['admin','locale','backend_default_locale']], function () {

    Route::group(['prefix' => 'recruitment'], function () {
        Route::get('index', [RecruitmentController::class, 'index'])->name('recruitment.index');
        Route::get('create', [RecruitmentController::class, 'create'])->name('recruitment.create');
        Route::post('store', [RecruitmentController::class, 'store'])->name('recruitment.store');
        Route::get('{id}/edit', [RecruitmentController::class, 'edit'])->where(['id' => '[0-9]+'])->name('recruitment.edit');
        Route::post('{id}/update', [RecruitmentController::class, 'update'])->where(['id' => '[0-9]+'])->name('recruitment.update');
        Route::get('{id}/delete', [RecruitmentController::class, 'delete'])->where(['id' => '[0-9]+'])->name('recruitment.delete');
        Route::delete('{id}/destroy', [RecruitmentController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('recruitment.destroy');
    });

});
