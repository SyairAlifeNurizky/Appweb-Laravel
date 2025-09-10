
<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

// Tampilkan daftar todos
Route::get('/', [TodoController::class, 'index'])->name('todos.index');

// Tambah todo baru
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

// Tandai todo selesai
Route::put('/todos/{id}/done', [TodoController::class, 'done'])->name('todos.done');

// Hapus todo
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');

