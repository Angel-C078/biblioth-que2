<?php

use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


//Chargement de la page accueil en utilisant bibliothèque controller en passant par la methode index

Route::get('/', [BibliothequeController::class, 'index'])->name('accueil');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/book/{book}',[BibliothequeController::class, 'reservation'])->name('book.reservation');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/borrow', [BibliothequeController::class, 'bookborrow'])->name('borrow');
});




require __DIR__.'/auth.php';
