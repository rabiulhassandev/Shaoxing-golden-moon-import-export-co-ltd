<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/sourcing-process', 'pages.sourcing-process')->name('sourcing-process');
Route::view('/quality', 'pages.quality')->name('quality');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/inquiry/thank-you', 'pages.inquiry-thanks')->name('inquiry.thanks');

Route::view('/fabrics', 'pages.fabrics.index')->name('fabrics.index');
Route::view('/fabrics/{fabric}', 'pages.fabrics.show')->name('fabrics.show');

Route::view('/news', 'pages.news.index')->name('news.index');
Route::view('/news/{post}', 'pages.news.show')->name('news.show');
