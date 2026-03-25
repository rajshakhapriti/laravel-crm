<?php

use App\Http\Controllers\Web\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth'])->group(function (): void {
    Route::redirect('/dashboard', '/contacts')->name('dashboard');
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::put('/contacts/{contactId}', [ContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{contactId}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    Route::post('/contacts/merge', [ContactController::class, 'merge'])->name('contacts.merge');
});
