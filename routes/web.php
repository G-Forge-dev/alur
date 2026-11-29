<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\BoardMemberController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ColumnController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/boards')
    ->middleware('auth')
    ->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('boards', [BoardController::class, 'index'])->name('boards.index');
    Route::post('boards', [BoardController::class, 'store'])->name('boards.store');
    Route::get('boards/{board}', [BoardController::class, 'show'])->name('boards.show');
    Route::put('boards/{board}', [BoardController::class, 'update'])->name('boards.update');
    Route::delete('boards/{board}', [BoardController::class, 'destroy'])->name('boards.destroy');

    Route::post('boards/{board}/members', [BoardMemberController::class, 'store'])->name('boards.members.store');
    Route::delete('boards/{board}/members/{user}', [BoardMemberController::class, 'destroy'])->name('boards.members.destroy');

    Route::post('boards/{board}/columns', [ColumnController::class, 'store'])->name('boards.columns.store');
    Route::put('columns/{column}', [ColumnController::class, 'update'])->name('columns.update');
    Route::delete('columns/{column}', [ColumnController::class, 'destroy'])->name('columns.destroy');

    Route::post('columns/{column}/cards', [CardController::class, 'store'])->name('columns.cards.store');
    Route::put('cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::put('cards/{card}/move', [CardController::class, 'move'])->name('cards.move');
    Route::delete('cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');

    Route::post('cards/{card}/comments', [CommentController::class, 'store'])->name('cards.comments.store');
});

require __DIR__.'/settings.php';
