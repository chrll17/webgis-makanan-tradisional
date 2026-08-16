<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PostingMakananController;
use App\Http\Controllers\GoogleController;

Route::controller(BerandaController::class)->group(function(){
    Route::get('/','index')->name('berandaindex');
    Route::get('/detailmakanan/{id}', 'show')->name('detailmakanan');

    // Route bawaanmu ini SEKARANG otomatis berfungsi sebagai API GeoJSON untuk fitur radius
    Route::get('/terdekat', 'cariTerdekat')->name('radiusterdekat');

    // --> TAMBAHKAN ROUTE API GEOJSON DI SINI <--
    Route::get('/api/geojson/makanan', 'getGeoJson')->name('api.geojson.makanan');
});

Route::middleware('auth')->controller(PostingMakananController::class)->group(function(){
    Route::get('/form-usulan','index')->name('postingmakananindex');
    Route::post('/form-usulan','store')->name('postingmakananstore');
    // Halaman list riwayat usulan milik user login
    Route::get('/riwayat', 'riwayat')->name('postingmakananriwayat');
    // Jalur route untuk proses hapus usulan
    Route::delete('/riwayat/{id}', 'destroy')->name('postingmakanandestroy');
    
    // Halaman form edit usulan
    Route::get('/form-usulan/{id}/edit', 'edit')->name('postingmakananedit');
    
    // Proses simpan update usulan
    Route::put('/form-usulan/{id}', 'update')->name('postingmakananupdate');
});

route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::middleware('guest')->controller(AuthController::class)->group(function(){
    route::get('/register','showRegister')->name('auth.showregister');    
    route::get('/login','showLogin')->name('auth.showlogin');
    route::post('/register','register')->name('register');
    route::post('/login','login')->name('login');
});

Route::middleware('guest')->controller(GoogleController::class)->group(function () {
    Route::get('/auth/google','redirectToGoogle')->name('google.login');
    Route::get('/auth/google/callback','handleGoogleCallback');
});