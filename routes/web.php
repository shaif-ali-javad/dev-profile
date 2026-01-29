<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('pages.profile', ['p' => config('profile')]))->name('profile');
Route::get('/projects', fn () => view('pages.projects', ['p' => config('profile')]))->name('projects');
Route::get('/contact', fn () => view('pages.contact', ['p' => config('profile')]))->name('contact');