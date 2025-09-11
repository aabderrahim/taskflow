<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


// Redirection vers login si non connecté
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tâches
    //Route::resource('tasks', TaskController::class)->except(['show', 'edit', 'create']); 
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
 // si tu en as besoin

    // On gère create, show et edit via Inertia directement si besoin

    // Routes personnalisées pour les tâches
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::patch('/tasks/{task}/assign', [TaskController::class, 'assign'])->name('tasks.assign');
    Route::get('/kanban', [TaskController::class, 'kanban'])->name('tasks.kanban');

    // Gestion des commentaires
    Route::post('/tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.store');
    Route::delete('/comments/{comment}', [TaskController::class, 'deleteComment'])->name('comments.destroy');


    Route::delete('/users-delete/{id}', [TaskController::class, 'delete'])->name('user.delete');

});

require __DIR__.'/auth.php';
