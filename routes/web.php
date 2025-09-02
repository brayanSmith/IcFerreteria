<?php

use App\Http\Controllers\MateriaPrimaController;
use App\Livewire\Ingredientes;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::resource('materias_primas', MateriaPrimaController::class);
//Route::get('materia-prima/{id}/edit', [MateriaPrimaController::class, 'edit'])->name('materia-prima.edit');
//Route::delete('materia-prima/{id}', [MateriaPrimaController::class, 'destroy'])->name('materia-prima.destroy');
Route::get('ingredientes', Ingredientes::class)->name('ingredientes');


require __DIR__.'/auth.php';
