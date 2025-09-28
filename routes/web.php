<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ZooController;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AnimalController;

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/');
    }
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


Route::middleware(AdminMiddleware::class)->group(function () {
    Route::get('/enclosures/create', [ZooController::class, 'createNewEnclosure']) -> name('zoo.enclosures.create');
    Route::post('/enclosures', [ZooController::class, 'storeNewEnclosure']) -> name('zoo.enclosures.store');
    Route::get('/enclosures/{id}/edit', [ZooController::class, 'editEnclosure']) -> name('zoo.enclosures.edit');
    Route::delete('/enclosures/{id}/delete', [ZooController::class, 'deleteEnclosure']) -> name('zoo.enclosures.delete');
    Route::patch('/enclosures/edit/store', [ZooController::class, 'storeEditedEnclosure']) -> name('zoo.enclosures.updateEdited');

    Route::post('/animals/store', [AnimalController::class, 'storeNewAnimal']) -> name('zoo.animals.store');
    Route::get('/animals/create', [AnimalController::class, 'createAnimal']) -> name('zoo.animals.create');
    Route::get('/animals/{id}/edit', [AnimalController::class, 'editAnimal']) -> name('zoo.animals.edit');
    Route::patch('/animals/edit/store', [AnimalController::class, 'storeEditedAnimal']) -> name('zoo.animals.updateEdited');
    Route::patch('/animals/{id}/delete', [AnimalController::class, 'deleteAnimal']) -> name('zoo.animals.delete');
    Route::get('/animals/archives', [AnimalController::class, 'listArchivedAnimals']) -> name('zoo.animals.archives');
    Route::patch('/animals/{id}/restore', [AnimalController::class, 'restoreAnimal']) -> name('zoo.animals.restore');
});


Route::middleware('auth')->group(function () {
    Route::get('/', [ZooController::class, 'index'])->name('zoo.index');
    Route::get('/enclosures', [ZooController::class, 'listEnclosures']) -> name('zoo.enclosures');
    Route::get('/enclosures/{id}', [ZooController::class, 'showEnclosure']) -> name('zoo.enclosures.show');
});


