<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AprendizController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Models\Aprendiz;

Route::redirect('/', '/aprendices');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/aprendices', [AprendizController::class, 'index'])
        ->name('aprendices.index')
        ->middleware('can:viewAny,' . Aprendiz::class);

    Route::get('/aprendices/create', [AprendizController::class, 'create'])
        ->name('aprendices.create')
        ->middleware('can:create,' . Aprendiz::class);

    Route::post('/aprendices', [AprendizController::class, 'store'])
        ->name('aprendices.store')
        ->middleware('can:create,' . Aprendiz::class);

    Route::get('/aprendices/{aprendiz}/edit', [AprendizController::class, 'edit'])
        ->name('aprendices.edit')
        ->middleware('can:update,aprendiz');

    Route::put('/aprendices/{aprendiz}', [AprendizController::class, 'update'])
        ->name('aprendices.update')
        ->middleware('can:update,aprendiz');

    Route::delete('/aprendices/{aprendiz}', [AprendizController::class, 'destroy'])
        ->name('aprendices.destroy')
        ->middleware('can:delete,aprendiz');
});

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

require __DIR__.'/auth.php';