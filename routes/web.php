<?php

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PageController;

Route::get('/', [WelcomeController::class, 'index']);
Route::get('/berita', [PostController::class, 'index']);
Route::get('/berita/{slug}', [PostController::class, 'show']);
Route::get('/galeri', [GalleryController::class, 'index']);
Route::get('/page/{slug}', [PageController::class, 'show']);
Route::view('/layanan', 'pages.services');
Route::view('/kontak', 'pages.contact');
