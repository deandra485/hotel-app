<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Hotels\HotelCreate;
use App\Livewire\Hotels\HotelEdit;
use App\Livewire\Hotels\HotelList;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', Dashboard::class)->name('dashboard');
Route::get('/hotels', HotelList::class)->name('hotels');
Route::get('/hotels/create', HotelCreate::class)->name('hotels.create');
Route::get('/hotels/{id}/edit', HotelEdit::class)->name('hotels.edit');

Route::get('/login', Login::class)->name('login');
