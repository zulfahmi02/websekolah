<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman statis
Route::get('/', function () {
    return view('home', ["title" => "Home"]);
});

Route::get('/history', function () {
    return view('history', ["title" => "History"]);
});

Route::get('/visimisi', function () {
    return view('visimisi', ["title" => "Visi-Misi"]);
});

Route::get('/struktur', function () {
    return view('struktur', ["title" => "Struktur"]);
});

Route::get('/galeri', function () {
    return view('galeri', ["title" => "Galery"]);
});

Route::get('/contact', function () {
    return view('contact', ["title" => "Hubungi Kami"]);
});

// Form submit
Route::post('/contact/submit', [ContactController::class, 'submit']);

