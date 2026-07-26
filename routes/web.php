<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/sourcing-process', [PageController::class, 'sourcingProcess'])->name('sourcing-process');
Route::get('/quality', [PageController::class, 'quality'])->name('quality');

Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/inquiry/thank-you', 'pages.inquiry-thanks')->name('inquiry.thanks');

Route::view('/fabrics', 'pages.fabrics.index')->name('fabrics.index');
Route::get('/fabrics/{fabric}', [PageController::class, 'fabric'])->name('fabrics.show');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{post}', [NewsController::class, 'show'])->name('news.show');
