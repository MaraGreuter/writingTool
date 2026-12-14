<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\RelationController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/characters/create', [CharacterController::class, 'create'])->name('character.create');
    Route::get('/characters', [CharacterController::class, 'index'])->name('character.index');
    Route::get('/characters/{id}', [CharacterController::class, 'show'])->name('character.show');
    Route::get('/characters/edit/{id}', [CharacterController::class, 'edit'])->name('character.edit');
    Route::put('/characters/{id}', [CharacterController::class, 'update'])->name('character.update');
    Route::post('/characters', [CharacterController::class, 'store'])->name('character.store');
    Route::delete('/characters/{id}', [CharacterController::class, 'destroy'])->name('character.delete');

    Route::get('/relations', [RelationController::class, 'index'])->name('relation.index');

    Route::get('/document/print', [DocumentController::class, 'download'])->name('document.print');

});

require __DIR__.'/auth.php';
