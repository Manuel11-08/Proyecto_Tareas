<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController; // Importar el controlador
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rutas protegidas (solo si estás logueado y VERIFICADO)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Ruta principal (Dashboard) que carga el TaskController
    Route::get('/dashboard', [TaskController::class, 'index'])->name('dashboard');
    
    // Rutas para las Tareas (Crear y Borrar)
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Ruta para guardar la ciudad
    Route::post('/profile/city', [TaskController::class, 'updateCity'])->name('profile.city');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';