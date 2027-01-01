<?php

use App\Livewire\About;
use App\Livewire\Home;
use App\Livewire\RecommendationForm;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/rekomendasi', RecommendationForm::class)->name('recommendation');
Route::get('/tentang', About::class)->name('about');
