<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Users\Table;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('Users', Table::class);

Route::get('/users', function () {
    return view('livewire.users.table');
})->name('users.index');

Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->middleware(['verified'])
        ->name('dashboard');

    Route::redirect('/settings', '/settings/profile');

    
    Route::get('/settings/profile', function () {
        return view('livewire.settings.profile');
    })->name('settings.profile');

    Route::get('/settings/password', function () {
        return view('livewire.settings.password');
    })->name('settings.password');

    Route::get('/settings/appearance', function () {
        return view('livewire.settings.appearance');
    })->name('settings.appearance');
});

// ✅ Correct typo in constant name
require __DIR__.'/auth.php';
