<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactFormController; // <-- TAMBAHKAN BARIS INI

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/tentang-kami', function () {
    return view('pages.about');
})->name('about');

Route::get('/layanan', function () {
    return view('pages.services');
})->name('services');

Route::get('/artikel', function () {
    return view('pages.articles');
})->name('articles');

/* |--------------------------------------------------------------------------
| Rute Hubungi Kami (YANG DIPERBAIKI)
|--------------------------------------------------------------------------
|
| Kita ganti rute 'hubungi-kami' Anda yang lama dengan dua rute ini.
|
*/

// Rute GET (Saat orang mengunjungi halaman)
Route::get('/hubungi-kami', [ContactFormController::class, 'show'])->name('contact');

// Rute POST (Saat orang menekan "KIRIM PESAN")
Route::post('/hubungi-kami', [ContactFormController::class, 'send'])->name('contact.send');